<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Modules\Settings\Models\Setting;
use App\Modules\Store\Support\Store;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

/**
 * php artisan sctech:preflight
 * Checks the settings that matter before (and after) going live. FAIL = fix first, WARN = check it, OK = fine.
 */
class PreflightCommand extends Command
{
    protected $signature = 'sctech:preflight';

    protected $description = 'Check that this install is ready for the public internet';

    private int $fails = 0;

    private int $warns = 0;

    public function handle(): int
    {
        $this->line('SC Tech preflight check');
        $this->newLine();

        $production = app()->environment('production');
        $this->check($production, 'APP_ENV is production', 'APP_ENV is "'.app()->environment().'". Set APP_ENV=production in .env', fail: true);
        $this->check(! config('app.debug'), 'APP_DEBUG is off', 'APP_DEBUG is on: visitors could see secrets in error pages. Set APP_DEBUG=false', fail: true);
        $this->check(str_starts_with((string) config('app.url'), 'https://'), 'APP_URL uses https', 'APP_URL is "'.config('app.url').'". Use https://your-domain in .env', fail: true);
        $this->check(filled(config('app.key')), 'APP_KEY is set', 'APP_KEY is missing: php artisan key:generate', fail: true);

        try {
            DB::select('select 1');
            $this->ok('Database connection works');
        } catch (Throwable) {
            $this->bad('Database connection failed', true);
        }

        $this->check(File::isWritable(storage_path('logs')) && File::isWritable(storage_path('framework')), 'storage/ is writable', 'storage/ is not writable by this user: chown -R www-data:www-data storage bootstrap/cache', fail: true);
        $this->check(in_array(config('session.driver'), ['redis', 'database', 'file'], true) && (config('session.secure') || ! str_starts_with((string) config('app.url'), 'https://')), 'Session cookie is secure', 'Session cookie is not marked secure although the site uses https', fail: false);
        $this->check(config('cache.default') !== 'array', 'Cache store is persistent', 'CACHE_STORE=array loses the cache on every request', fail: false);

        // Backups
        $marker = config('sctech.backup_dir').'/last-backup';
        $age = is_file($marker) ? (time() - filemtime($marker)) / 3600 : null;
        $this->check($age !== null && $age < 36, 'A backup ran in the last 36 hours', $age === null ? 'No backup found yet. Run: scripts/backup.sh (cron does it daily)' : 'Last backup is '.round($age).' hours old', fail: false);

        // Monitoring and mail
        $this->check(filled(config('sentry.dsn') ?: config('sctech.sentry_dsn')), 'Error monitoring (Sentry) is set', 'Sentry is not set. Optional, but recommended: see docs/GO_LIVE.md', fail: false);
        $this->check(! in_array(config('mail.default'), ['log', 'array'], true), 'Mail is configured', 'MAIL_MAILER is "'.config('mail.default').'": no real emails are sent (the site does not send mail yet)', fail: false);

        // Content and people
        try {
            $this->check(User::role(User::ROLE_SUPER_ADMIN)->count() >= 1, 'A super-admin exists', 'No super-admin user', fail: true);
            $this->check(! User::where('email', 'like', '%@sctech.local')->exists(), 'No default admin@sctech.local login', 'The first install login admin@sctech.local still exists: create your own admin and delete it', fail: false);
            $this->check(Setting::value('contact_email') !== null, 'Contact email is set', 'Site > Settings has no contact email', fail: false);
            if (Store::enabled()) {
                $this->check(filled(Setting::value('store_bkash_number')) || filled(Setting::value('store_nagad_number')) || filled(Setting::value('store_rocket_number')), 'Store has a payment number', 'The store is open but no bKash/Nagad/Rocket number is set', fail: true);
            }
        } catch (Throwable) {
            $this->bad('Could not read users/content (migrations missing?)', true);
        }

        $this->newLine();
        $this->line("Result: {$this->fails} to fix, {$this->warns} to check.");

        return $this->fails > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function check(bool $passed, string $okText, string $badText, bool $fail): void
    {
        $passed ? $this->ok($okText) : $this->bad($badText, $fail);
    }

    private function ok(string $text): void
    {
        $this->line("  <info>OK</info>    $text");
    }

    private function bad(string $text, bool $fail): void
    {
        if ($fail) {
            $this->fails++;
            $this->line("  <error>FAIL</error>  $text");
        } else {
            $this->warns++;
            $this->line("  <comment>WARN</comment>  $text");
        }
    }
}

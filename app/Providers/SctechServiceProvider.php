<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\User;
use App\Modules\Settings\Models\Setting;
use App\Policies\SettingPolicy;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class SctechServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Behind an HTTPS proxy (Cloudflare, Nginx Proxy Manager ...): trust it, so the site knows
        // the visitor really used https and sees the real visitor IP. Set TRUSTED_PROXIES=* in .env.
        if ($proxies = config('sctech.trusted_proxies')) {
            Request::setTrustedProxies(
                $proxies === '*' ? ['*'] : array_map('trim', explode(',', $proxies)),
                Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_HOST
                    | Request::HEADER_X_FORWARDED_PORT | Request::HEADER_X_FORWARDED_PROTO,
            );
        }

        // If APP_URL is https, every generated link (login form, Livewire, assets) must be https too.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // super-admin can do everything.
        Gate::before(function ($user) {
            return (method_exists($user, 'hasRole') && $user->hasRole(User::ROLE_SUPER_ADMIN)) ? true : null;
        });

        // Models outside app/Models need their policy registered by hand.
        Gate::policy(Setting::class, SettingPolicy::class);

        // Audit log: sign-ins and sign-outs.
        Event::listen(Login::class, function (Login $event) {
            $user = $event->user;
            AuditLog::record(
                'login',
                $user instanceof User ? $user : null,
                userId: $user->getAuthIdentifier(),
            );
        });

        Event::listen(Logout::class, function (Logout $event) {
            $user = $event->user;
            if ($user === null) {
                return;
            }
            AuditLog::record(
                'logout',
                $user instanceof User ? $user : null,
                userId: $user->getAuthIdentifier(),
            );
        });

        Event::listen(Failed::class, function (Failed $event) {
            // Only the email is stored. The password is never written to the log.
            AuditLog::record('login_failed', null, null, [
                'email' => $event->credentials['email'] ?? null,
            ]);
        });
    }
}

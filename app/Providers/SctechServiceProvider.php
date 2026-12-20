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
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class SctechServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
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

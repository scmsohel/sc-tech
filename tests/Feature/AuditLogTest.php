<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_a_user_is_logged_without_the_password(): void
    {
        User::factory()->create(['email' => 'a@example.test']);

        $log = AuditLog::where('event', 'created')->where('auditable_type', User::class)->firstOrFail();

        $this->assertSame('a@example.test', $log->new_values['email']);
        $this->assertArrayNotHasKey('password', $log->new_values);
        $this->assertArrayNotHasKey('remember_token', $log->new_values);
    }

    public function test_changing_a_user_is_logged_with_old_and_new_value(): void
    {
        $user = User::factory()->create(['name' => 'Old Name']);

        $user->update(['name' => 'New Name']);

        $log = AuditLog::where('event', 'updated')->firstOrFail();
        $this->assertSame('Old Name', $log->old_values['name']);
        $this->assertSame('New Name', $log->new_values['name']);
    }

    public function test_changing_only_a_secret_is_not_logged(): void
    {
        $user = User::factory()->create();

        $user->forceFill(['remember_token' => 'abc'])->save();
        $user->update(['password' => 'a-new-password-123']);

        $this->assertSame(0, AuditLog::where('event', 'updated')->count());
    }

    public function test_deleting_a_user_is_logged(): void
    {
        $user = User::factory()->create();

        $user->delete();

        $this->assertTrue(AuditLog::where('event', 'deleted')->exists());
    }

    public function test_login_and_logout_are_logged(): void
    {
        $user = User::factory()->create();

        event(new Login('web', $user, false));
        event(new Logout('web', $user));

        $this->assertSame($user->id, AuditLog::where('event', 'login')->firstOrFail()->user_id);
        $this->assertSame($user->id, AuditLog::where('event', 'logout')->firstOrFail()->user_id);
    }

    public function test_failed_login_stores_the_email_but_never_the_password(): void
    {
        event(new Failed('web', null, ['email' => 'x@example.test', 'password' => 'secret-pass-123']));

        $log = AuditLog::where('event', 'login_failed')->firstOrFail();

        $this->assertSame('x@example.test', $log->new_values['email']);
        $this->assertStringNotContainsString('secret-pass-123', json_encode($log->getAttributes()));
    }

    public function test_log_rows_cannot_be_changed_or_deleted(): void
    {
        $log = AuditLog::record('login');

        $this->assertFalse($log->update(['event' => 'tampered']));
        $this->assertFalse($log->delete());
        $this->assertSame('login', $log->fresh()->event);
    }
}

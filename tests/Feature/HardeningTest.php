<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_sent(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeaderMissing('Strict-Transport-Security');
        $this->assertStringNotContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_hsts_is_sent_only_over_https(): void
    {
        $this->get('https://localhost/')->assertOk()->assertHeader('Strict-Transport-Security');
    }

    public function test_private_pages_are_not_cached_or_indexed(): void
    {
        $response = $this->get('/orders/track')->assertOk();

        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_health_endpoint_reports_ok(): void
    {
        $this->get('/health')->assertOk()->assertExactJson(['status' => 'ok']);
    }

    public function test_preflight_command_runs_and_flags_a_non_production_setup(): void
    {
        $this->artisan('sctech:preflight')
            ->expectsOutputToContain('SC Tech preflight check')
            ->assertExitCode(1); // the test environment is not production, so something must be flagged
    }

    public function test_two_factor_secret_is_encrypted_and_kept_out_of_the_audit_log(): void
    {
        $this->seed(RolesSeeder::class);
        $user = User::factory()->create()->assignRole('super-admin');

        $user->saveAppAuthenticationSecret('ZXQWSECRET99');

        $raw = DB::table('users')->where('id', $user->id)->value('app_authentication_secret');
        $this->assertNotNull($raw);
        $this->assertNotSame('ZXQWSECRET99', $raw);
        $this->assertSame('ZXQWSECRET99', $user->fresh()->getAppAuthenticationSecret());
        $this->assertStringNotContainsString('ZXQWSECRET99', AuditLog::all()->toJson());
    }

    public function test_admin_login_and_profile_pages_open(): void
    {
        $this->seed(RolesSeeder::class);
        Filament::setCurrentPanel('admin');
        $admin = User::factory()->create()->assignRole('super-admin');

        $this->get('/admin/login')->assertOk();
        $this->actingAs($admin)->get('/admin/profile')->assertOk();
    }
}

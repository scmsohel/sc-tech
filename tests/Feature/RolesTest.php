<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_the_three_roles(): void
    {
        $this->seed(RolesSeeder::class);

        foreach (['super-admin', 'editor', 'customer'] as $name) {
            $this->assertTrue(Role::where('name', $name)->exists(), "Role $name is missing");
        }
    }

    public function test_seeder_makes_oldest_user_super_admin_and_is_safe_to_repeat(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();

        $this->seed(RolesSeeder::class);
        $this->seed(RolesSeeder::class);

        $this->assertTrue($first->fresh()->hasRole('super-admin'));
        $this->assertFalse($second->fresh()->hasRole('super-admin'));
        $this->assertSame(3, Role::count());
    }

    public function test_only_staff_can_access_the_admin_panel(): void
    {
        $this->seed(RolesSeeder::class);
        $panel = Filament::getPanel('admin');

        $superAdmin = User::factory()->create()->assignRole('super-admin');
        $editor = User::factory()->create()->assignRole('editor');
        $customer = User::factory()->create()->assignRole('customer');
        $nobody = User::factory()->create();

        $this->assertTrue($superAdmin->canAccessPanel($panel));
        $this->assertTrue($editor->canAccessPanel($panel));
        $this->assertFalse($customer->canAccessPanel($panel));
        $this->assertFalse($nobody->canAccessPanel($panel));
    }

    public function test_super_admin_passes_every_gate_but_editor_does_not(): void
    {
        $this->seed(RolesSeeder::class);

        $superAdmin = User::factory()->create()->assignRole('super-admin');
        $editor = User::factory()->create()->assignRole('editor');

        $this->assertTrue($superAdmin->can('anything-at-all'));
        $this->assertFalse($editor->can('anything-at-all'));
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect();
    }

    public function test_customer_cannot_open_the_admin_panel(): void
    {
        $this->seed(RolesSeeder::class);
        $customer = User::factory()->create()->assignRole('customer');

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_editor_can_open_the_panel_but_not_the_users_page(): void
    {
        $this->seed(RolesSeeder::class);
        $editor = User::factory()->create()->assignRole('editor');

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->get('/admin/audit-logs')->assertForbidden();
    }

    public function test_super_admin_can_open_users_and_audit_log(): void
    {
        $this->seed(RolesSeeder::class);
        $superAdmin = User::factory()->create()->assignRole('super-admin');

        $this->actingAs($superAdmin)->get('/admin')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/users')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/audit-logs')->assertOk();
    }
}

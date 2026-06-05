<?php

namespace Tests\Feature\Authorization;

use App\Enums\Permission as PermissionEnum;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PermissionDashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_redirects_users_to_their_permission_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_staff_permission_cannot_visit_admin_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $staff = User::factory()->create();
        $staff->assignRole('staff');

        $this->actingAs($staff)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_client_permission_can_visit_client_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $client = User::factory()->create();
        $client->assignRole('client');

        $this->actingAs($client)
            ->get(route('client.dashboard'))
            ->assertOk();
    }

    public function test_direct_admin_permission_can_visit_admin_dashboard_without_admin_role(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->withTwoFactor()->create();
        $user->givePermissionTo(PermissionEnum::AccessAdmin->value);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_admin_permission_requires_two_factor_to_visit_admin_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('security.edit'))
            ->assertSessionHasErrors('two_factor');
    }

    public function test_admin_role_without_admin_access_permission_cannot_visit_admin_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        Role::findByName('admin', 'web')
            ->revokePermissionTo(PermissionEnum::AccessAdmin->value);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}

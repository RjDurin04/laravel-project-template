<?php

namespace Tests\Feature\Authorization;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_redirects_users_to_their_role_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_staff_cannot_visit_admin_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $staff = User::factory()->create();
        $staff->assignRole('staff');

        $this->actingAs($staff)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_client_can_visit_client_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $client = User::factory()->create();
        $client->assignRole('client');

        $this->actingAs($client)
            ->get(route('client.dashboard'))
            ->assertOk();
    }
}

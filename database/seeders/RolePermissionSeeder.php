<?php

namespace Database\Seeders;

use App\Enums\Permission as PermissionEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(PermissionEnum::cases())
            ->mapWithKeys(fn (PermissionEnum $permission): array => [
                $permission->value => Permission::findOrCreate($permission->value, 'web'),
            ]);

        $admin = Role::findOrCreate('admin', 'web');
        $staff = Role::findOrCreate('staff', 'web');
        $client = Role::findOrCreate('client', 'web');

        $admin->syncPermissions($permissions->values()->all());

        $staff->syncPermissions([
            PermissionEnum::AccessStaff->value,
            PermissionEnum::AccessClient->value,
            PermissionEnum::ViewUsers->value,
            PermissionEnum::ViewReports->value,
        ]);

        $client->syncPermissions([
            PermissionEnum::AccessClient->value,
        ]);
    }
}

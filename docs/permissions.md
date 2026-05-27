# Permissions

Roles and permissions are managed by Spatie Laravel Permission.

Seeded roles:

- `admin`
- `staff`
- `client`

Permissions live in `App\Enums\Permission` and are seeded by `Database\Seeders\RolePermissionSeeder`.

There is no duplicate `users.role` column. Use roles and permissions from Spatie's tables:

```php
$user->assignRole('staff');

if ($user->can(App\Enums\Permission::ViewReports->value)) {
    // ...
}
```

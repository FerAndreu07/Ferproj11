<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionNames = [
            'manage employees',
            'manage departments',
            'manage users',
            'access filament',
            'view dashboard',
            'view employees page',
            'view departments page',
            'view user accounts page',
            'view about page',
            'view contact page',
        ];

        $permissions = collect($permissionNames)
            ->mapWithKeys(fn (string $name) => [$name => Permission::findOrCreate($name, 'web')]);

        $admin = Role::findOrCreate('Admin', 'web');
        $hrStaff = Role::findOrCreate('HR Staff', 'web');
        $employee = Role::findOrCreate('Employee', 'web');

        $admin->syncPermissions($permissions->values());
        $hrStaff->syncPermissions($permissions->only([
            'manage employees',
            'manage departments',
            'manage users',
            'view dashboard',
            'view employees page',
            'view departments page',
            'view user accounts page',
            'view about page',
            'view contact page',
        ])->values());
        $employee->syncPermissions($permissions->only([
            'view dashboard',
            'view employees page',
            'view departments page',
            'view about page',
            'view contact page',
        ])->values());
    }
}

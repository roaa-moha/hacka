<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',

            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            'organizations.view',
            'organizations.show',
            'organizations.approve',
            'organizations.reject',
            'organizations.delete',
            'organizations.restore',

            'organization.users.view',
            'organization.users.create',
            'organization.users.update',
            'organization.users.delete',

            'hackathons.view',
            'hackathons.create',
            'hackathons.update',
            'hackathons.delete',
            'hackathons.publish',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        Role::findByName('Super Admin', 'web')
            ->syncPermissions(
                Permission::where('guard_name', 'web')->get()
            );

        Role::findByName('User Management', 'web')
            ->syncPermissions([
                'users.view',
                'users.create',
                'users.update',
                'users.delete',
            ]);

        Role::findByName('Role Management', 'web')
            ->syncPermissions([
                'roles.view',
                'roles.create',
                'roles.update',
                'roles.delete',
            ]);

        Role::findByName('organization', 'web')
            ->syncPermissions([
                'organization.users.view',
                'organization.users.create',
                'organization.users.update',
                'organization.users.delete',
            ]);

        Role::findByName('Hackathons Management', 'web')
            ->syncPermissions([
            'hackathons.view',
            'hackathons.create',
            'hackathons.update',
            'hackathons.delete',
            'hackathons.publish',
            ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
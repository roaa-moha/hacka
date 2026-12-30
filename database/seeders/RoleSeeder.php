<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);

        Role::firstOrCreate(['name' => 'organization', 'guard_name' => 'web']);

        Role::firstOrCreate(['name' => 'User Management', 'guard_name' => 'web']);

        Role::firstOrCreate(['name' => 'Role Management', 'guard_name' => 'web']);

        Role::firstOrCreate(['name' => 'participant', 'guard_name' => 'web']);
        
        Role::firstOrCreate(['name' => 'Hackathons Management', 'guard_name' => 'web']);
    }
}
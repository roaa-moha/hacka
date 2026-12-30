<?php

namespace Database\Seeders;

use App\Models\Hackathon;
use App\Models\User;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);

        // حساب الأدمن التجريبي
        $admin = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'username',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $admin->assignRole('Super Admin');

        // 40 مستخدمًا عاديًا
        User::factory(40)->create();

        // 10 حسابات شركات مع بيانات الجهات
        for ($i = 0; $i < 10; $i++) {

            $user = User::factory()->create([
                'status' => 'active',
            ]);

            $organization = Organization::factory()->create();

            $organization->owners()->attach($user->id, [
                'is_owner' => true,
            ]);

            $user->assignRole('organization');
        }

        Hackathon::factory()->count(10)->create();
    }
}
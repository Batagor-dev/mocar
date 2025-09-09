<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Admin\User\Entities\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(MenuSeeder::class);
        $this->call(SettingSeeder::class);

        $user = User::create([
            'username'          => 'superadmin',
            'email'             => 'superadmin@gmail.com',
            'password'          => Hash::make(config('general.default_password')),
            'email_verified_at' => '2025-08-22 10:44:22',
            'status'            => 'Active',
        ]);
        $user->assignRole('Super Admin');

        $user = User::create([
            'username'          => 'administrator',
            'email'             => 'administrator@gmail.com',
            'password'          => Hash::make(config('general.default_password')),
            'email_verified_at' => '2025-08-22 10:44:22',
            'status'            => 'Active',
        ]);
        $user->assignRole('Administrator');

        $user = User::create([
            'username'          => 'user',
            'email'             => 'user@gmail.com',
            'password'          => Hash::make(config('general.default_password')),
            'email_verified_at' => '2025-08-22 10:44:22',
            'status'            => 'Active',
        ]);
        $user->assignRole('User');
    }
}

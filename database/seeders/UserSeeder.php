<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User (Superadmin)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'userid' => 'admin',
                'password' => Hash::make('password'),
                'is_active' => true,
                'is_superadmin' => true,  // Super admin - can access all menus
                'can_access_admin_panel' => true,
            ]
        );
        $admin->assignRole('admin');

        // Manager User
        $manager = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager User',
                'userid' => 'manager',
                'password' => Hash::make('password'),
                'is_active' => true,
                'is_superadmin' => false,
                'can_access_admin_panel' => true,
            ]
        );
        $manager->assignRole('manager');

        // Regular User
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'userid' => 'user',
                'password' => Hash::make('password'),
                'is_active' => true,
                'is_superadmin' => false,
            ]
        );
        $user->assignRole('user');

        // Create 10 more demo users
        for ($i = 1; $i <= 10; $i++) {
            User::firstOrCreate(
                ['email' => "user{$i}@example.com"],
                [
                    'name' => "Demo User {$i}",
                    'userid' => "user_{$i}",
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'is_superadmin' => false,
                ]
            );
        }
    }
}

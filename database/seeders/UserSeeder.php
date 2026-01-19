<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Super Admin ----
        $superAdmin = User::firstOrCreate(
            ['userid' => 'superadmin'],
            [
                'name' => 'Super Admin',
                'user_code' => 'SA-001',
                'email' => 'superadmin@example.com',
                'phone' => '01700000000',
                'password' => Hash::make('password'),
                'is_superuser' => true,
                'can_access_admin_panel' => true,
                'is_active' => true,
            ]
        );
        $superAdmin->assignRole('superadmin');

        // ---- Admin ----
        $admin = User::firstOrCreate(
            ['userid' => 'admin'],
            [
                'name' => 'Admin User',
                'user_code' => 'AD-001',
                'email' => 'admin@example.com',
                'phone' => '01700000001',
                'password' => Hash::make('password'),
                'can_access_admin_panel' => true,
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // ---- Vendor ----
        $vendor = User::firstOrCreate(
            ['userid' => 'vendor'],
            [
                'name' => 'Demo Vendor',
                'user_code' => 'VN-001',
                'email' => 'vendor@example.com',
                'phone' => '01700000002',
                'password' => Hash::make('password'),
                'can_access_admin_panel' => false,
                'is_active' => true,
            ]
        );
        $vendor->assignRole('vendor');
    }
}

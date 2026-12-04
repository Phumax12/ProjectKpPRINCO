<?php

namespace Database\Seeders;

use App\Models\CustomerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Only run if in local environment or explicitly enabled
        if (!app()->isLocal() && !env('PRINTCO_SEED_DEMO_USERS', false)) {
            return;
        }

        // 1. Admin
        User::updateOrCreate(
            ['email' => 'admin@printco.local'],
            [
                'name' => 'Admin PRINT.CO',
                'password' => Hash::make('PrintCoAdmin#2026'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // 2. Pegawai
        User::updateOrCreate(
            ['email' => 'pegawai@printco.local'],
            [
                'name' => 'Pegawai PRINT.CO',
                'password' => Hash::make('PrintCoPegawai#2026'),
                'role' => 'employee',
                'is_active' => true,
            ]
        );

        // 3. Pelanggan Demo
        $customer = User::updateOrCreate(
            ['email' => 'pelanggan@printco.local'],
            [
                'name' => 'Pelanggan Demo',
                'password' => Hash::make('PrintCoPelanggan#2026'),
                'role' => 'customer',
                'is_active' => true,
            ]
        );

        CustomerProfile::updateOrCreate(
            ['user_id' => $customer->id],
            [
                'phone' => '081234567890',
                'address' => 'Jl. Percetakan No. 10, Jakarta Pusat',
            ]
        );
    }
}


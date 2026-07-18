<?php

namespace Database\Seeders;

use App\Models\JokiProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed data user awal: admin + contoh joki
     */
    public function run(): void
    {
        // ===== ADMIN =====
        $admin = User::updateOrCreate(
            ['email' => 'admin@mljoki.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@mljoki.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'phone'    => '081234567890',
            ]
        );

        // ===== JOKI 1 =====
        $joki1 = User::updateOrCreate(
            ['email' => 'joki1@mljoki.com'],
            [
                'name'     => 'Rizky Joki Pro',
                'email'    => 'joki1@mljoki.com',
                'password' => Hash::make('joki123'),
                'role'     => 'joki',
                'phone'    => '082233445566',
            ]
        );

        JokiProfile::updateOrCreate(
            ['user_id' => $joki1->id],
            [
                'bio'             => 'Joki profesional dengan pengalaman 3 tahun. Spesialisasi Mythic+.',
                'mlbb_username'   => 'RizkyPro',
                'win_rate'        => 75,
                'highest_rank'    => 'Mythical Glory',
                'total_completed' => 120,
                'is_available'    => true,
            ]
        );

        // ===== JOKI 2 =====
        $joki2 = User::updateOrCreate(
            ['email' => 'joki2@mljoki.com'],
            [
                'name'     => 'Andi Booster',
                'email'    => 'joki2@mljoki.com',
                'password' => Hash::make('joki123'),
                'role'     => 'joki',
                'phone'    => '087788990011',
            ]
        );

        JokiProfile::updateOrCreate(
            ['user_id' => $joki2->id],
            [
                'bio'             => 'Main sejak season 1, garansi naik rank dalam waktu cepat!',
                'mlbb_username'   => 'AndiBoost',
                'win_rate'        => 70,
                'highest_rank'    => 'Mythical Honor',
                'total_completed' => 85,
                'is_available'    => true,
            ]
        );

        // ===== CUSTOMER CONTOH =====
        User::updateOrCreate(
            ['email' => 'customer@mljoki.com'],
            [
                'name'     => 'Budi Customer',
                'email'    => 'customer@mljoki.com',
                'password' => Hash::make('customer123'),
                'role'     => 'customer',
                'phone'    => '089900112233',
            ]
        );
    }
}

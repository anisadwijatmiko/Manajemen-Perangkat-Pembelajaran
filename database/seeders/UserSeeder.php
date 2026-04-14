<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'status' => 'aktif',
        ]);

        // Admin (Waka Kurikulum)
        User::create([
            'name' => 'Waka Kurikulum',
            'email' => 'anisadwijatmiko@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        // Karyawan 1 - Guru Produktif
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'status' => 'aktif',
        ]);

        // Karyawan 2 - Staff TU
        User::create([
            'name' => 'Sri Wahyuni',
            'email' => 'sri.wahyuni@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'status' => 'aktif',
        ]);

        // Karyawan 3 - Guru Normatif (BARU)
        User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'status' => 'aktif',
        ]);

        // Karyawan 4 - Guru BK (BARU)
        User::create([
            'name' => 'Dewi Kartika',
            'email' => 'dewi.kartika@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'status' => 'aktif',
        ]);
    }
}
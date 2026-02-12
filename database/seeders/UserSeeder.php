<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (Super Admin)
        $admin = User::firstOrCreate(
            ['email' => 'admin123@gmail.com'],
            ['name' => 'Super Admin', 'password' => Hash::make('password')]
        );
        $admin->assignRole('super_admin');

        // Petugas
        $petugas = User::firstOrCreate(
            ['email' => 'petugas@gmail.com'],
            ['name' => 'Petugas Lab', 'password' => Hash::make('password')]
        );
        $petugas->assignRole('petugas');

        // Peminjam (Siswa)
        $peminjam = User::firstOrCreate(
            ['email' => 'peminjam@gmail.com'],
            ['name' => 'Budi Santoso', 'password' => Hash::make('password')]
        );
        $peminjam->assignRole('peminjam');

        // Another Peminjam
        $peminjam2 = User::firstOrCreate(
            ['email' => 'ani@gmail.com'],
            ['name' => 'Ani Lestari', 'password' => Hash::make('password')]
        );
        $peminjam2->assignRole('peminjam');
    }
}

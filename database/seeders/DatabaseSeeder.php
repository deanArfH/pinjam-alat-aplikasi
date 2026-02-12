<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            MajorSeeder::class,
            KelasSeeder::class,
            UserSeeder::class,
            KategoriSeeder::class,
            AlatSeeder::class,
            PeminjamanSeeder::class,
        ]);
    }
}

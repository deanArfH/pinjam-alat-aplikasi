<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Elektronik', 'Kabel', 'Kamera', 'Audio', 'Lainnya'];

        foreach ($categories as $cat) {
            Kategori::firstOrCreate(['nama' => $cat]);
        }
    }
}

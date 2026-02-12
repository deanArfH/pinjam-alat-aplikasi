<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alat;
use App\Models\Kategori;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = Kategori::where('nama', 'Elektronik')->first();
        $kabel = Kategori::where('nama', 'Kabel')->first();
        $kamera = Kategori::where('nama', 'Kamera')->first();

        if ($elektronik) {
            Alat::firstOrCreate(['nama_alat' => 'Proyektor Epson'], [
                'kategori_id' => $elektronik->id,
                'stok' => 5,
                'harga_satuan' => 5000000,
                'kondisi_awal' => 'baik',
                'spesifikasi' => 'HDMI/VGA Support',
            ]);
        }

        if ($kabel) {
            Alat::firstOrCreate(['nama_alat' => 'Kabel HDMI 5m'], [
                'kategori_id' => $kabel->id,
                'stok' => 10,
                'harga_satuan' => 150000,
                'kondisi_awal' => 'baik',
                'spesifikasi' => 'High Speed HDMI',
            ]);
        }

        if ($kamera) {
            Alat::firstOrCreate(['nama_alat' => 'Canon DSLR 1500D'], [
                'kategori_id' => $kamera->id,
                'stok' => 3,
                'harga_satuan' => 7000000,
                'kondisi_awal' => 'baik',
                'spesifikasi' => 'Includes 18-55mm Kit Lens',
            ]);
        }
    }
}

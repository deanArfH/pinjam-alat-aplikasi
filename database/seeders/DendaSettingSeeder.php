<?php

namespace Database\Seeders;

use App\Models\DendaSetting;
use Illuminate\Database\Seeder;

class DendaSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'tarif_per_hari',
                'value' => 5000,
                'description' => 'Tarif denda keterlambatan per hari (Rp)',
            ],
            [
                'key' => 'persen_rusak',
                'value' => 50,
                'description' => 'Persentase denda jika barang rusak (%)',
            ],
            [
                'key' => 'persen_hilang',
                'value' => 100,
                'description' => 'Persentase denda jika barang hilang (%)',
            ],
        ];

        foreach ($settings as $setting) {
            DendaSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}

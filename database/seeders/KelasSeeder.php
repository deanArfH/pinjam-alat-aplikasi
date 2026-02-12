<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Major;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $rpl = Major::where('code', 'RPL')->first();
        $tkj = Major::where('code', 'TKJ')->first();
        $dkv = Major::where('code', 'DKV')->first();

        if ($rpl) {
            Kelas::firstOrCreate(['name' => 'X RPL 1'], ['major_id' => $rpl->id, 'level' => 10, 'is_active' => true]);
            Kelas::firstOrCreate(['name' => 'XI RPL 1'], ['major_id' => $rpl->id, 'level' => 11, 'is_active' => true]);
            Kelas::firstOrCreate(['name' => 'XII RPL 1'], ['major_id' => $rpl->id, 'level' => 12, 'is_active' => true]);
        }

        if ($tkj) {
            Kelas::firstOrCreate(['name' => 'X TKJ 1'], ['major_id' => $tkj->id, 'level' => 10, 'is_active' => true]);
        }

         if ($dkv) {
            Kelas::firstOrCreate(['name' => 'X DKV 1'], ['major_id' => $dkv->id, 'level' => 10, 'is_active' => true]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        $majors = [
            ['name' => 'Rekayasa Perangkat Lunak', 'code' => 'RPL', 'is_active' => true],
            ['name' => 'Teknik Komputer dan Jaringan', 'code' => 'TKJ', 'is_active' => true],
            ['name' => 'Desain Komunikasi Visual', 'code' => 'DKV', 'is_active' => true],
        ];

        foreach ($majors as $major) {
            \App\Models\Major::firstOrCreate(['code' => $major['code']], $major);
        }
    }
}

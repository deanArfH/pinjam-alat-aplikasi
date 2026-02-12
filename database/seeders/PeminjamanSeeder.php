<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\User;
use App\Models\Alat;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $peminjam = User::where('email', 'peminjam@gmail.com')->first();
        $alat1 = Alat::first();
        
        if ($peminjam && $alat1) {
            // 1. Pending Loan
            $p1 = Peminjaman::create([
                'user_id' => $peminjam->id,
                'tanggal_pinjam' => now(),
                'rencana_kembali' => now()->addDays(3),
                'keperluan' => 'Praktik Multimedia',
                'status' => 'pending',
            ]);
            
            PeminjamanDetail::create([
                'peminjaman_id' => $p1->id,
                'alat_id' => $alat1->id,
                'quantity' => 1,
            ]);

            // 2. Approved Loan
            $p2 = Peminjaman::create([
                'user_id' => $peminjam->id,
                'tanggal_pinjam' => now()->subDays(1),
                'rencana_kembali' => now()->addDays(2),
                'keperluan' => 'Project Akhir',
                'status' => 'disetujui',
            ]);

             PeminjamanDetail::create([
                'peminjaman_id' => $p2->id,
                'alat_id' => $alat1->id,
                'quantity' => 2,
            ]);
        }
    }
}

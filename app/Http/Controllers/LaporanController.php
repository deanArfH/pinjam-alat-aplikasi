<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function print()
    {
        $peminjamans = Peminjaman::with(['user', 'details.alat'])->latest()->get();

        return view('petugas.laporan', compact('peminjamans'));
    }
}

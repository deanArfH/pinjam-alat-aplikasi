<?php

namespace App\Filament\Peminjam\Widgets;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class PeminjamanStats extends BaseWidget
{
    protected function getStats(): array
    {
        $userId = Auth::id();

        return [
            Stat::make('Total Riwayat', Peminjaman::where('user_id', $userId)->count())
                ->description('Total semua peminjaman'),

            Stat::make('Pinjaman Berjalan', Peminjaman::where('user_id', $userId)->where('status', 'disetujui')->count())
                ->description('Sedang dipinjam')
                ->color('success'),

            Stat::make('Menunggu Proses', Peminjaman::where('user_id', $userId)->where('status', 'pending')->count())
                ->description('Menunggu persetujuan')
                ->color('warning'),

            Stat::make('Sudah Kembali', Peminjaman::where('user_id', $userId)->where('status', 'dikembalikan')->count())
                ->description('Selesai dikembalikan')
                ->color('info'),

            Stat::make('Peminjaman Ditolak', Peminjaman::where('user_id', $userId)->where('status', 'ditolak')->count())
                ->description('Ditolak')
                ->color('danger'), // Merah

            Stat::make('Denda Belum Lunas', Pengembalian::whereHas('peminjaman', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->where('status_pembayaran', 'belum_bayar')->count())
                ->description('Perlu dibayar')
                ->color('danger'),
        ];
    }
}

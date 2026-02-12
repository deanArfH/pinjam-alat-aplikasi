<?php

namespace App\Filament\Petugas\Widgets;

use App\Models\Peminjaman;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PetugasStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Menunggu Verifikasi', Peminjaman::where('status', 'pending')->count())
                ->description('Perlu diverifikasi')
                ->color('warning')
                ->icon('heroicon-o-clock'),

            Stat::make('Sedang Dipinjam', Peminjaman::where('status', 'disetujui')->count())
                ->description('Belum dikembalikan')
                ->color('success')
                ->icon('heroicon-o-clipboard-document-check'),

            Stat::make('Sudah Dikembalikan', Peminjaman::where('status', 'dikembalikan')->count())
                ->description('Selesai dikembalikan')
                ->color('info')
                ->icon('heroicon-o-arrow-uturn-left'),

            Stat::make('Ditolak', Peminjaman::where('status', 'ditolak')->count())
                ->description('Peminjaman ditolak')
                ->color('danger')
                ->icon('heroicon-o-x-circle'),
        ];
    }
}

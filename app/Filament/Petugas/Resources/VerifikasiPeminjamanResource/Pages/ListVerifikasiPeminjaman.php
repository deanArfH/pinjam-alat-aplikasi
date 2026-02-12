<?php

namespace App\Filament\Petugas\Resources\VerifikasiPeminjamanResource\Pages;

use App\Filament\Petugas\Resources\VerifikasiPeminjamanResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;

class ListVerifikasiPeminjaman extends ListRecords
{
    protected static string $resource = VerifikasiPeminjamanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak_laporan')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->url(route('petugas.laporan.print'))
                ->openUrlInNewTab(),
        ];
    }
}

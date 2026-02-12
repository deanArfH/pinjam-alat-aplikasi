<?php

namespace App\Filament\Peminjam\Resources\PengembalianSayaResource\Pages;

use App\Filament\Peminjam\Resources\PengembalianSayaResource;
use App\Models\Peminjaman;
use Filament\Resources\Pages\CreateRecord;

class CreatePengembalianSaya extends CreateRecord
{
    protected static string $resource = PengembalianSayaResource::class;

    protected function afterCreate(): void
    {
        // Update status peminjaman menjadi 'dikembalikan'
        $pengembalian = $this->record;
        $peminjaman = Peminjaman::find($pengembalian->peminjaman_id);

        if ($peminjaman) {
            $peminjaman->update(['status' => 'dikembalikan']);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

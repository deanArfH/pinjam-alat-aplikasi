<?php

namespace App\Filament\Peminjam\Resources\PengembalianSayaResource\Pages;

use App\Filament\Peminjam\Resources\PengembalianSayaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPengembalianSaya extends ListRecords
{
    protected static string $resource = PengembalianSayaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Kembalikan Alat'),
        ];
    }
}

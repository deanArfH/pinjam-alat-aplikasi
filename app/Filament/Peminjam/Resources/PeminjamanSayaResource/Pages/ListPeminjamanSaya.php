<?php

namespace App\Filament\Peminjam\Resources\PeminjamanSayaResource\Pages;

use App\Filament\Peminjam\Resources\PeminjamanSayaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPeminjamanSaya extends ListRecords
{
    protected static string $resource = PeminjamanSayaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

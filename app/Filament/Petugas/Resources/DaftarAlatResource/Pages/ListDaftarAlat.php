<?php

namespace App\Filament\Petugas\Resources\DaftarAlatResource\Pages;

use App\Filament\Petugas\Resources\DaftarAlatResource;
use Filament\Resources\Pages\ListRecords;

class ListDaftarAlat extends ListRecords
{
    protected static string $resource = DaftarAlatResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

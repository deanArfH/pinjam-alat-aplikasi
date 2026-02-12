<?php

namespace App\Filament\Peminjam\Resources\DaftarAlatResource\Pages;

use App\Filament\Peminjam\Resources\DaftarAlatResource;
use Filament\Resources\Pages\ListRecords;

class ListDaftarAlat extends ListRecords
{
    protected static string $resource = DaftarAlatResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

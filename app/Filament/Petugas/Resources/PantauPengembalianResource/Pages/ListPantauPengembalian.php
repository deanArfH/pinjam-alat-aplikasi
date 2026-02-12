<?php

namespace App\Filament\Petugas\Resources\PantauPengembalianResource\Pages;

use App\Filament\Petugas\Resources\PantauPengembalianResource;
use Filament\Resources\Pages\ListRecords;

class ListPantauPengembalian extends ListRecords
{
    protected static string $resource = PantauPengembalianResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

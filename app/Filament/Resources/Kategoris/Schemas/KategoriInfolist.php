<?php

namespace App\Filament\Resources\Kategoris\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class KategoriInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('nama')
                ->label('Nama Kategori'),

            TextEntry::make('deskripsi')
                ->label('Deskripsi')
                ->placeholder('-'),

            TextEntry::make('created_at')
                ->dateTime()
                ->placeholder('-'),

            TextEntry::make('updated_at')
                ->dateTime()
                ->placeholder('-'),
        ]);
    }
}

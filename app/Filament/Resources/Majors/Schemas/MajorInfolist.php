<?php

namespace App\Filament\Resources\Majors\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MajorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_jurusan'),
TextEntry::make('kode_jurusan'),

            ]);
    }
}

<?php

namespace App\Filament\Resources\Siswas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SiswaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('siswa_id')
                    ->numeric(),
                TextEntry::make('nisn'),
                TextEntry::make('nomor_telepon'),
                TextEntry::make('gender')
                    ->badge(),
                TextEntry::make('adress')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('foto_Siswa')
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

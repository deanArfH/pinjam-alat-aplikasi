<?php

namespace App\Filament\Resources\Alats\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AlatInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('nama_alat')
                ->label('Nama Alat'),

            TextEntry::make('kategori.nama')
                ->label('Kategori'),

            TextEntry::make('stok')
                ->label('Stok'),

            TextEntry::make('harga_satuan')
                ->label('Harga Satuan')
                ->money('IDR'),

            TextEntry::make('kondisi_awal')
                ->label('Kondisi Awal')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'baik' => 'success',
                    'rusak ringan' => 'warning',
                    'rusak berat' => 'danger',
                    default => 'gray',
                }),

            TextEntry::make('spesifikasi')
                ->label('Spesifikasi')
                ->placeholder('-'),

            ImageEntry::make('gambar')
                ->label('Gambar'),

            TextEntry::make('created_at')
                ->dateTime()
                ->placeholder('-'),

            TextEntry::make('updated_at')
                ->dateTime()
                ->placeholder('-'),
        ]);
    }
}

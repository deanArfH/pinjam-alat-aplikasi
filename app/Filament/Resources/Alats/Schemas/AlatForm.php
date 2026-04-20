<?php

namespace App\Filament\Resources\Alats\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AlatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('kategori_id')
                ->label('Kategori')
                ->required()
                ->relationship('kategori', 'nama')
                ->searchable()
                ->preload(),

            TextInput::make('nama_alat')
                ->label('Nama Alat')
                ->required()
                ->maxLength(255),

            TextInput::make('stok')
                ->label('Stok')
                ->required()
                ->numeric()
                ->default(0)
                ->minValue(0),

            TextInput::make('harga_satuan')
                ->label('Harga Satuan')
                ->required()
                ->numeric()
                ->prefix('Rp')
                ->default(0),

            TextInput::make('denda_per_hari')
                ->label('Denda Per Hari (Opsional)')
                ->numeric()
                ->prefix('Rp')
                ->nullable()
                ->placeholder('Kosongkan untuk pakai tarif global')
                ->helperText('Tarif denda keterlambatan per hari khusus alat ini.'),

            TextInput::make('persen_rusak')
                ->label('Persen Denda Rusak (Opsional)')
                ->numeric()
                ->suffix('%')
                ->nullable()
                ->placeholder('Kosongkan untuk pakai tarif global')
                ->helperText('Persentase denda kerusakan khusus alat ini (dari harga satuan).'),

            TextInput::make('persen_hilang')
                ->label('Persen Denda Hilang (Opsional)')
                ->numeric()
                ->suffix('%')
                ->nullable()
                ->placeholder('Kosongkan untuk pakai tarif global')
                ->helperText('Persentase denda kehilangan khusus alat ini (dari harga satuan).'),

            Select::make('kondisi_awal')
                ->label('Kondisi Awal')
                ->required()
                ->options([
                    'baik' => 'Baik',
                    'rusak ringan' => 'Rusak Ringan',
                    'rusak berat' => 'Rusak Berat',
                ])
                ->default('baik'),

            Textarea::make('spesifikasi')
                ->label('Spesifikasi')
                ->rows(4)
                ->nullable(),

            FileUpload::make('gambar')
                ->label('Gambar')
                ->image()
                ->directory('alat-images')
                ->maxSize(2048)
                ->nullable(),
        ]);
    }
}

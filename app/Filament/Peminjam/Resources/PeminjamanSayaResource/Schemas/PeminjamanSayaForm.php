<?php

namespace App\Filament\Peminjam\Resources\PeminjamanSayaResource\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PeminjamanSayaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(1)
                ->schema([
                    Section::make('Data Peminjaman')
                        ->schema([
                            DatePicker::make('tanggal_pinjam')
                                ->label('Tanggal Pinjam')
                                ->required()
                                ->default(now()),

                            DatePicker::make('rencana_kembali')
                                ->label('Rencana Kembali')
                                ->required()
                                ->afterOrEqual('tanggal_pinjam'),

                            Textarea::make('keperluan')
                                ->label('Keperluan')
                                ->required()
                                ->rows(4),
                        ]),

                    Section::make('Daftar Barang')
                        ->schema([
                            Repeater::make('details')
                                ->label('Peminjaman Details')
                                ->relationship()
                                ->schema([
                                    Select::make('alat_id')
                                        ->label('Alat')
                                        ->relationship('alat', 'nama_alat')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(fn ($state, callable $set) => $set('quantity', 1)),

                                    TextInput::make('quantity')
                                        ->label('Jumlah')
                                        ->required()
                                        ->numeric()
                                        ->minValue(1)
                                        ->default(1),
                                ])
                                ->columns(2)
                                ->addActionLabel('Tambahkan ke detail peminjaman')
                                ->defaultItems(1)
                                ->grid(1),
                        ]),
                ]),
        ]);
    }
}

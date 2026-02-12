<?php

namespace App\Filament\Resources\Peminjamans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PeminjamanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')
                ->label('Peminjam')
                ->required()
                ->relationship('user', 'name')
                ->searchable()
                ->preload(),

            DatePicker::make('tanggal_pinjam')
                ->label('Tanggal Pinjam')
                ->required()
                ->default(now()),

            DatePicker::make('rencana_kembali')
                ->label('Rencana Kembali')
                ->required()
                ->afterOrEqual('tanggal_pinjam'),

            Textarea::make('keperluan')
                ->label('Keperluan Peminjaman')
                ->required()
                ->rows(3),

            Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Pending',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak',
                    'dikembalikan' => 'Dikembalikan',
                ])
                ->default('pending')
                ->required(),

            Repeater::make('details')
                ->label('Daftar Barang')
                ->relationship()
                ->schema([
                    Select::make('alat_id')
                        ->label('Nama Alat')
                        ->relationship('alat', 'nama_alat')
                        ->required()
                        ->searchable()
                        ->preload(),

                    TextInput::make('quantity')
                        ->label('Quantity')
                        ->required()
                        ->numeric()
                        ->default(1)
                        ->minValue(1),
                ])
                ->columns(2)
                ->defaultItems(1)
                ->addActionLabel('Tambah Barang')
                ->reorderable(false),
        ]);
    }
}

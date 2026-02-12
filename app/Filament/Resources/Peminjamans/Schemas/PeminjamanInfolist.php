<?php

namespace App\Filament\Resources\Peminjamans\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PeminjamanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('user.name')
                ->label('Peminjam'),

            TextEntry::make('tanggal_pinjam')
                ->label('Tanggal Pinjam')
                ->date(),

            TextEntry::make('rencana_kembali')
                ->label('Rencana Kembali')
                ->date(),

            TextEntry::make('keperluan')
                ->label('Keperluan Peminjaman'),

            TextEntry::make('status')
                ->label('Status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'pending' => 'warning',
                    'disetujui' => 'success',
                    'ditolak' => 'danger',
                    'dikembalikan' => 'info',
                    default => 'gray',
                }),

            RepeatableEntry::make('details')
                ->label('Daftar Barang')
                ->schema([
                    TextEntry::make('alat.nama_alat')
                        ->label('Nama Alat'),

                    TextEntry::make('quantity')
                        ->label('Quantity'),
                ])
                ->columns(2),

            TextEntry::make('created_at')
                ->dateTime()
                ->placeholder('-'),

            TextEntry::make('updated_at')
                ->dateTime()
                ->placeholder('-'),
        ]);
    }
}

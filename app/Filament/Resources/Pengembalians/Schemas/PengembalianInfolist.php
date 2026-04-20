<?php

namespace App\Filament\Resources\Pengembalians\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PengembalianInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('nomor_pengembalian')
                ->label('Nomor Pengembalian'),

            TextEntry::make('peminjaman.nomor_peminjaman')
                ->label('Nomor Peminjaman'),

            TextEntry::make('peminjaman.user.name')
                ->label('Peminjam'),

            TextEntry::make('tanggal_kembali')
                ->label('Tanggal Kembali')
                ->date(),

            TextEntry::make('total_denda')
                ->label('Total Denda')
                ->money('IDR'),

            TextEntry::make('status_pembayaran')
                ->label('Status Pembayaran')
                ->badge()
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'belum_bayar' => 'Belum Bayar',
                    'pending_konfirmasi' => 'Menunggu Konfirmasi',
                    'lunas' => 'Lunas',
                    default => ucfirst($state),
                })
                ->color(fn (string $state): string => match ($state) {
                    'belum_bayar' => 'danger',
                    'pending_konfirmasi' => 'warning',
                    'lunas' => 'success',
                    default => 'gray',
                }),

            TextEntry::make('created_at')
                ->dateTime()
                ->placeholder('-'),

            TextEntry::make('updated_at')
                ->dateTime()
                ->placeholder('-'),
        ]);
    }
}

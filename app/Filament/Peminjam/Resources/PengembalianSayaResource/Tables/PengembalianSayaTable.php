<?php

namespace App\Filament\Peminjam\Resources\PengembalianSayaResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PengembalianSayaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_pengembalian')
                    ->label('No. Pengembalian')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('peminjaman.nomor_peminjaman')
                    ->label('No. Peminjaman')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('peminjaman.details.alat.nama_alat')
                    ->label('Alat Dikembalikan')
                    ->listWithLineBreaks()
                    ->limitList(3),

                TextColumn::make('tanggal_kembali')
                    ->label('Tanggal Kembali')
                    ->date()
                    ->sortable(),

                TextColumn::make('total_denda')
                    ->label('Denda')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('status_pembayaran')
                    ->label('Status Bayar')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'lunas' => 'success',
                        'belum_bayar' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'lunas' => 'Lunas',
                        'belum_bayar' => 'Belum Bayar',
                        default => $state,
                    }),
            ])
            ->filters([])
            ->actions([])
            ->bulkActions([])
            ->defaultSort('created_at', 'desc');
    }
}

<?php

namespace App\Filament\Petugas\Resources\DaftarAlatResource\Tables;

use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DaftarAlatTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['kategori']))
            ->columns([
                ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->circular()
                    ->defaultImageUrl(url('/placeholder.png')),

                TextColumn::make('nama_alat')
                    ->label('Nama Alat')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('kategori.nama')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('stok')
                    ->label('Stok Tersedia')
                    ->sortable()
                    ->alignCenter()
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'danger'),

                TextColumn::make('kondisi_awal')
                    ->label('Kondisi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'baik' => 'success',
                        'rusak ringan' => 'warning',
                        'rusak berat' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('denda_per_hari')
                    ->label('Denda/Hari')
                    ->formatStateUsing(fn ($state) => $state ? 'Rp ' . number_format($state, 0, ',', '.') : 'Tarif Global')
                    ->color(fn ($state) => $state ? 'info' : 'gray')
                    ->sortable(),

                TextColumn::make('persen_rusak')
                    ->label('% Rusak')
                    ->formatStateUsing(fn ($state) => $state !== null ? $state . '%' : 'Global')
                    ->color(fn ($state) => $state !== null ? 'warning' : 'gray')
                    ->sortable(),

                TextColumn::make('persen_hilang')
                    ->label('% Hilang')
                    ->formatStateUsing(fn ($state) => $state !== null ? $state . '%' : 'Global')
                    ->color(fn ($state) => $state !== null ? 'danger' : 'gray')
                    ->sortable(),

                TextColumn::make('spesifikasi')
                    ->label('Spesifikasi')
                    ->limit(50)
                    ->tooltip(fn ($state) => $state)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([])
            ->bulkActions([]);
    }
}

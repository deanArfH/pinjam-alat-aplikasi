<?php

namespace App\Filament\Resources\DendaSettings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DendaSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label('Jenis Setting')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tarif_per_hari' => 'info',
                        'persen_rusak' => 'warning',
                        'persen_hilang' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'tarif_per_hari' => 'Tarif Per Hari',
                        'persen_rusak' => 'Persen Rusak',
                        'persen_hilang' => 'Persen Hilang',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('value')
                    ->label('Nilai')
                    ->formatStateUsing(function ($record) {
                        if ($record->key === 'tarif_per_hari') {
                            return 'Rp ' . number_format($record->value, 0, ',', '.');
                        }
                        return $record->value . '%';
                    })
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Keterangan')
                    ->wrap(),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->bulkActions([]);
    }
}

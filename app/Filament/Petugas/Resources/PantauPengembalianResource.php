<?php

namespace App\Filament\Petugas\Resources;

use App\Filament\Petugas\Resources\PantauPengembalianResource\Pages;
use App\Models\Peminjaman;
use BackedEnum;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Table;
use App\Filament\Petugas\Resources\PantauPengembalianResource\Tables\PantauPengembalianTable;

class PantauPengembalianResource extends Resource
{
    protected static ?string $model = Peminjaman::class;
    protected static ?string $navigationLabel = 'Pantau Pengembalian';
    protected static ?string $label = 'Pantau Pengembalian';
    protected static ?string $pluralLabel = 'Pantau Pengembalian';
    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('status', 'disetujui');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return PantauPengembalianTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPantauPengembalian::route('/'),
        ];
    }
}

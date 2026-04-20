<?php

namespace App\Filament\Petugas\Resources;

use App\Filament\Petugas\Resources\DaftarAlatResource\Pages;
use App\Models\Alat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use App\Filament\Petugas\Resources\DaftarAlatResource\Tables\DaftarAlatTable;

class DaftarAlatResource extends Resource
{
    protected static ?string $model = Alat::class;
    protected static ?string $navigationLabel = 'Daftar Alat';
    protected static ?string $label = 'Daftar Alat';
    protected static ?string $pluralLabel = 'Daftar Alat';
    protected static ?int $navigationSort = 0;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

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
        return DaftarAlatTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDaftarAlat::route('/'),
        ];
    }
}

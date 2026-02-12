<?php

namespace App\Filament\Petugas\Resources;

use App\Filament\Petugas\Resources\VerifikasiPeminjamanResource\Pages;
use App\Models\Peminjaman;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use App\Filament\Petugas\Resources\VerifikasiPeminjamanResource\Tables\VerifikasiPeminjamanTable;

class VerifikasiPeminjamanResource extends Resource
{
    protected static ?string $model = Peminjaman::class;
    protected static ?string $navigationLabel = 'Verifikasi Peminjaman';
    protected static ?string $label = 'Verifikasi Peminjaman';
    protected static ?string $pluralLabel = 'Verifikasi Peminjaman';
    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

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
        return VerifikasiPeminjamanTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVerifikasiPeminjaman::route('/'),
        ];
    }
}

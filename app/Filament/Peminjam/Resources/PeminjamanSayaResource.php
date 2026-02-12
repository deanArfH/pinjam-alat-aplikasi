<?php

namespace App\Filament\Peminjam\Resources;

use App\Filament\Peminjam\Resources\PeminjamanSayaResource\Pages;
use App\Models\Peminjaman;
use BackedEnum;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use App\Filament\Peminjam\Resources\PeminjamanSayaResource\Schemas\PeminjamanSayaForm;
use App\Filament\Peminjam\Resources\PeminjamanSayaResource\Tables\PeminjamanSayaTable;

class PeminjamanSayaResource extends Resource
{
    protected static ?string $model = Peminjaman::class;
    protected static ?string $navigationLabel = 'Peminjaman Saya';
    protected static ?string $label = 'Peminjaman Saya';
    protected static ?string $pluralLabel = 'Peminjaman Saya';
    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', Auth::id());
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PeminjamanSayaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeminjamanSayaTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPeminjamanSaya::route('/'),
            'create' => Pages\CreatePeminjamanSaya::route('/create'),
        ];
    }
}

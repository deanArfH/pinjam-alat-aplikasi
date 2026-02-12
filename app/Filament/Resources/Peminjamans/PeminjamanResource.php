<?php

namespace App\Filament\Resources\Peminjamans;

use App\Filament\Resources\Peminjamans\Pages\CreatePeminjaman;
use App\Filament\Resources\Peminjamans\Pages\EditPeminjaman;
use App\Filament\Resources\Peminjamans\Pages\ListPeminjamans;
use App\Filament\Resources\Peminjamans\Pages\ViewPeminjaman;
use App\Filament\Resources\Peminjamans\Schemas\PeminjamanForm;
use App\Filament\Resources\Peminjamans\Schemas\PeminjamanInfolist;
use App\Filament\Resources\Peminjamans\Tables\PeminjamansTable;
use App\Models\Peminjaman;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PeminjamanResource extends Resource
{
    protected static ?string $model = Peminjaman::class;
    protected static ?string $navigationLabel = 'Peminjaman';
    protected static ?string $breadcrumb = 'Peminjaman';
    protected static ?string $modelLabel = 'Peminjaman';
    protected static ?string $pluralModelLabel = 'Peminjaman';
    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static string|BackedEnum|null $activeNavigationIcon = 'heroicon-s-clipboard-document-list';
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Peminjaman';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return PeminjamanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PeminjamanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeminjamansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPeminjamans::route('/'),
            'create' => CreatePeminjaman::route('/create'),
            'view' => ViewPeminjaman::route('/{record}'),
            'edit' => EditPeminjaman::route('/{record}/edit'),
        ];
    }
}

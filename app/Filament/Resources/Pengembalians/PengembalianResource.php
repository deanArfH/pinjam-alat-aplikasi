<?php

namespace App\Filament\Resources\Pengembalians;

use App\Filament\Resources\Pengembalians\Pages\CreatePengembalian;
use App\Filament\Resources\Pengembalians\Pages\EditPengembalian;
use App\Filament\Resources\Pengembalians\Pages\ListPengembalians;
use App\Filament\Resources\Pengembalians\Pages\ViewPengembalian;
use App\Filament\Resources\Pengembalians\Schemas\PengembalianForm;
use App\Filament\Resources\Pengembalians\Schemas\PengembalianInfolist;
use App\Filament\Resources\Pengembalians\Tables\PengembaliansTable;
use App\Models\Pengembalian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PengembalianResource extends Resource
{
    protected static ?string $model = Pengembalian::class;
    protected static ?string $navigationLabel = 'Pengembalian';
    protected static ?string $breadcrumb = 'Pengembalian';
    protected static ?string $modelLabel = 'Pengembalian';
    protected static ?string $pluralModelLabel = 'Pengembalian';
    protected static ?int $navigationSort = 2; // Below Peminjaman

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path';
    protected static string|BackedEnum|null $activeNavigationIcon = 'heroicon-s-arrow-path';
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Peminjaman';

    protected static ?string $recordTitleAttribute = 'nomor_pengembalian';

    public static function form(Schema $schema): Schema
    {
        return PengembalianForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PengembalianInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengembaliansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPengembalians::route('/'),
            'create' => CreatePengembalian::route('/create'),
            'view' => ViewPengembalian::route('/{record}'),
            'edit' => EditPengembalian::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Peminjam\Resources;

use App\Filament\Peminjam\Resources\PengembalianSayaResource\Pages;
use App\Models\Pengembalian;
use BackedEnum;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use App\Filament\Peminjam\Resources\PengembalianSayaResource\Schemas\PengembalianSayaForm;
use App\Filament\Peminjam\Resources\PengembalianSayaResource\Tables\PengembalianSayaTable;

class PengembalianSayaResource extends Resource
{
    protected static ?string $model = Pengembalian::class;
    protected static ?string $navigationLabel = 'Pengembalian Saya';
    protected static ?string $label = 'Pengembalian Saya';
    protected static ?string $pluralLabel = 'Pengembalian Saya';
    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-uturn-left';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('peminjaman', function ($query) {
                $query->where('user_id', Auth::id());
            });
    }

    public static function form(Schema $schema): Schema
    {
        return PengembalianSayaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengembalianSayaTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengembalianSaya::route('/'),
            'create' => Pages\CreatePengembalianSaya::route('/create'),
        ];
    }
}

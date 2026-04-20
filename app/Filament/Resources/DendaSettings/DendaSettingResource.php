<?php

namespace App\Filament\Resources\DendaSettings;

use App\Models\DendaSetting;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use App\Filament\Resources\DendaSettings\Schemas\DendaSettingForm;
use App\Filament\Resources\DendaSettings\Tables\DendaSettingsTable;

class DendaSettingResource extends Resource
{
    protected static ?string $model = DendaSetting::class;
    protected static ?string $navigationLabel = 'Setting Denda';
    protected static ?string $label = 'Setting Denda';
    protected static ?string $pluralLabel = 'Setting Denda';
    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 10;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return DendaSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DendaSettingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDendaSettings::route('/'),
            'edit' => Pages\EditDendaSetting::route('/{record}/edit'),
        ];
    }
}

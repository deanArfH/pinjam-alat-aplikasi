<?php

namespace App\Filament\Resources\Kelas\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class KelasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('major_id')
                ->label('Major')
                ->required()
                ->relationship('major', 'name'),

            TextInput::make('name')
                ->required(),

            TextInput::make('level')
                ->required()
                ->numeric(),

            Toggle::make('is_active')
                ->required(),
        ]);
    }
}

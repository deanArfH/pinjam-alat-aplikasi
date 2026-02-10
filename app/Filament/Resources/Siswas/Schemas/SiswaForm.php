<?php

namespace App\Filament\Resources\Siswas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('siswa_id')
                    ->required()
                    ->numeric(),
                TextInput::make('nisn')
                    ->required(),
                TextInput::make('nomor_telepon')
                    ->tel()
                    ->required(),
                Select::make('gender')
                    ->options(['laki-laki' => 'Laki laki', 'perempuan' => 'Perempuan'])
                    ->required(),
                Textarea::make('adress')
                    ->columnSpanFull(),
                TextInput::make('foto_Siswa'),
            ]);
    }
}

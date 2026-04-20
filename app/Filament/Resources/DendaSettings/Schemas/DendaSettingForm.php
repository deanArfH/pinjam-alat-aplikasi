<?php

namespace App\Filament\Resources\DendaSettings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DendaSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('key')
                ->label('Jenis Setting')
                ->disabled()
                ->dehydrated(false),

            TextInput::make('value')
                ->label('Nilai')
                ->required()
                ->numeric()
                ->helperText('Untuk tarif per hari: masukkan nominal Rupiah. Untuk persentase: masukkan angka persen (misal 50 untuk 50%)'),

            TextInput::make('description')
                ->label('Keterangan')
                ->disabled()
                ->dehydrated(false),
        ]);
    }
}

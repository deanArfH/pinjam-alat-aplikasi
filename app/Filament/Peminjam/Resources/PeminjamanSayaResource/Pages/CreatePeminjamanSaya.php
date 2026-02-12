<?php

namespace App\Filament\Peminjam\Resources\PeminjamanSayaResource\Pages;

use App\Filament\Peminjam\Resources\PeminjamanSayaResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePeminjamanSaya extends CreateRecord
{
    protected static string $resource = PeminjamanSayaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending'; // Default status for new requests
        return $data;
    }
}

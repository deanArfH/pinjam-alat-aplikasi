<?php

namespace App\Filament\Peminjam\Resources\PengembalianSayaResource\Schemas;

use App\Models\Peminjaman;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class PengembalianSayaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('peminjaman_id')
                ->label('Peminjaman')
                ->options(function () {
                    return Peminjaman::where('user_id', Auth::id())
                        ->where('status', 'disetujui')
                        ->whereDoesntHave('pengembalian')
                        ->get()
                        ->mapWithKeys(function ($peminjaman) {
                            $alatNames = $peminjaman->details->map(fn ($d) => $d->alat->nama_alat)->join(', ');
                            return [$peminjaman->id => $peminjaman->nomor_peminjaman . ' — ' . $alatNames];
                        });
                })
                ->searchable()
                ->required()
                ->helperText('Pilih peminjaman yang sudah disetujui untuk dikembalikan'),

            DatePicker::make('tanggal_kembali')
                ->label('Tanggal Kembali')
                ->required()
                ->default(now()),
        ]);
    }
}

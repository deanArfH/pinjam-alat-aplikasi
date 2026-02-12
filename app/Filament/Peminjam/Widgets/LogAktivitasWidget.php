<?php

namespace App\Filament\Peminjam\Widgets;

use App\Models\Peminjaman;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class LogAktivitasWidget extends BaseWidget
{
    protected static ?string $heading = 'Log Aktivitas Peminjaman';
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Peminjaman::query()
                    ->where('user_id', Auth::id())
                    ->with(['user', 'details.alat'])
                    ->latest('created_at')
            )
            ->columns([
                TextColumn::make('status')
                    ->label('Status Pinjaman')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'disetujui' => 'success',
                        'ditolak' => 'danger',
                        'dikembalikan' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'dikembalikan' => 'Dikembalikan',
                        default => $state,
                    }),

                TextColumn::make('user.name')
                    ->label('Nama User'),

                TextColumn::make('details.alat.nama_alat')
                    ->label('Nama Alat')
                    ->listWithLineBreaks()
                    ->limitList(3),

                TextColumn::make('tanggal_pinjam')
                    ->label('Waktu Pinjam')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('rencana_kembali')
                    ->label('Rencana Kembali')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at', 'desc');
    }
}

<?php

namespace App\Filament\Widgets;

use App\Models\Peminjaman;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class AdminLogAktivitasWidget extends BaseWidget
{
    protected static ?string $heading = 'Log Aktivitas Peminjaman';
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Peminjaman::query()
                    ->with(['user', 'details.alat'])
                    ->latest('created_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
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

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Peminjam')
                    ->searchable(),

                Tables\Columns\TextColumn::make('details.alat.nama_alat')
                    ->label('Nama Alat')
                    ->listWithLineBreaks()
                    ->limitList(3),

                Tables\Columns\TextColumn::make('tanggal_pinjam')
                    ->label('Waktu Pinjam')
                    ->date('d M Y')
                    ->sortable(),
            ]);
    }
}

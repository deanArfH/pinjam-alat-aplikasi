<?php

namespace App\Filament\Resources\Pengembalians\Tables;

use App\Models\ActivityLog;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class PengembaliansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_pengembalian')
                    ->label('No. Pengembalian')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('peminjaman.nomor_peminjaman')
                    ->label('No. Pinjam')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('peminjaman.user.name')
                    ->label('Peminjam')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tanggal_kembali')
                    ->label('Tanggal Kembali')
                    ->date()
                    ->sortable(),

                TextColumn::make('kondisi_barang')
                    ->label('Kondisi')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'baik' => 'success',
                        'rusak' => 'warning',
                        'hilang' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => ucfirst($state ?? '-'))
                    ->sortable(),

                TextColumn::make('denda_keterlambatan')
                    ->label('Denda Terlambat')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('denda_kerusakan')
                    ->label('Denda Kerusakan')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('total_denda')
                    ->label('Total Denda')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'belum_bayar' => 'danger',
                        'pending_konfirmasi' => 'warning',
                        'lunas' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'belum_bayar' => 'Belum Bayar',
                        'pending_konfirmasi' => 'Menunggu Konfirmasi',
                        'lunas' => 'Lunas',
                        default => ucfirst($state),
                    }),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('konfirmasiLunas')
                    ->label('Konfirmasi Lunas')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pembayaran Denda')
                    ->modalDescription('Apakah Anda yakin ingin mengkonfirmasi pembayaran denda ini sebagai LUNAS? Pastikan pembayaran sudah diterima.')
                    ->modalSubmitActionLabel('Ya, Konfirmasi Lunas')
                    ->visible(fn ($record) => $record->total_denda > 0 && $record->status_pembayaran !== 'lunas')
                    ->action(function ($record) {
                        $record->update(['status_pembayaran' => 'lunas']);

                        ActivityLog::log(
                            action: 'denda_dikonfirmasi_lunas',
                            description: "Pembayaran denda dikonfirmasi lunas untuk pengembalian {$record->nomor_pengembalian}. Total: Rp " . number_format($record->total_denda, 0, ',', '.'),
                            modelType: get_class($record),
                            modelId: $record->id,
                            properties: [
                                'nomor_pengembalian' => $record->nomor_pengembalian,
                                'total_denda' => $record->total_denda,
                            ],
                        );

                        Notification::make()
                            ->title('Pembayaran denda dikonfirmasi lunas')
                            ->body("Denda Rp " . number_format($record->total_denda, 0, ',', '.') . " telah dikonfirmasi lunas.")
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

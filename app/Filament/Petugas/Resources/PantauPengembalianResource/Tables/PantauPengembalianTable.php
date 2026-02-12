<?php

namespace App\Filament\Petugas\Resources\PantauPengembalianResource\Tables;

use App\Models\Pengembalian;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class PantauPengembalianTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_peminjaman')
                    ->label('No. Peminjaman')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Nama Peminjam')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('details.alat.nama_alat')
                    ->label('Nama Perangkat')
                    ->listWithLineBreaks()
                    ->limitList(3),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn () => 'Sedang Dipinjam'),

                TextColumn::make('tanggal_pinjam')
                    ->label('Tanggal Pinjam')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('rencana_kembali')
                    ->label('Rencana Kembali')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn ($record) => now()->greaterThan($record->rencana_kembali) ? 'danger' : 'success'),
            ])
            ->actions([
                Action::make('kembalikan')
                    ->label('Kembalikan')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('warning')
                    ->modalHeading('Proses Pengembalian Alat')
                    ->modalWidth('lg')
                    ->form(function ($record) {
                        $fields = [];

                        // Info alat yang dipinjam
                        $alatNames = $record->details->map(fn ($d) => $d->alat->nama_alat . ' (Rp ' . number_format($d->alat->harga_satuan, 0, ',', '.') . ')')->join(', ');

                        $fields[] = TextInput::make('alat_info')
                            ->label('Alat Dipinjam')
                            ->default($alatNames)
                            ->disabled()
                            ->dehydrated(false);

                        $fields[] = Select::make('kondisi_barang')
                            ->label('Kondisi Barang')
                            ->options([
                                'baik' => 'Baik — Rp 0 (Tidak ada denda)',
                                'rusak' => 'Rusak — 50% dari harga barang',
                                'hilang' => 'Hilang — 100% dari harga barang',
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) use ($record) {
                                $totalHarga = $record->details->sum(fn ($d) => $d->alat->harga_satuan * $d->quantity);
                                $denda = match ($state) {
                                    'baik' => 0,
                                    'rusak' => $totalHarga * 0.5,
                                    'hilang' => $totalHarga,
                                    default => 0,
                                };
                                $set('total_denda', number_format($denda, 0, ',', '.'));
                            });

                        $fields[] = TextInput::make('total_denda')
                            ->label('Total Denda (Rp)')
                            ->default('0')
                            ->disabled()
                            ->dehydrated(false);

                        $fields[] = DatePicker::make('tanggal_kembali')
                            ->label('Tanggal Kembali')
                            ->required()
                            ->default(now());

                        $fields[] = Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->placeholder('Keterangan tambahan (opsional)')
                            ->rows(3);

                        return $fields;
                    })
                    ->modalSubmitActionLabel('Konfirmasi')
                    ->modalCancelActionLabel('Batal')
                    ->action(function ($record, array $data) {
                        // Calculate denda
                        $totalHarga = $record->details->sum(fn ($d) => $d->alat->harga_satuan * $d->quantity);
                        $denda = match ($data['kondisi_barang']) {
                            'baik' => 0,
                            'rusak' => $totalHarga * 0.5,
                            'hilang' => $totalHarga,
                            default => 0,
                        };

                        // Create pengembalian record
                        Pengembalian::create([
                            'peminjaman_id' => $record->id,
                            'tanggal_kembali' => $data['tanggal_kembali'],
                            'total_denda' => $denda,
                            'kondisi_barang' => $data['kondisi_barang'],
                            'keterangan' => $data['keterangan'] ?? null,
                            'status_pembayaran' => $denda > 0 ? 'belum_bayar' : 'lunas',
                        ]);

                        // Update peminjaman status
                        $record->update(['status' => 'dikembalikan']);

                        Notification::make()
                            ->title('Pengembalian berhasil diproses')
                            ->body('Denda: Rp ' . number_format($denda, 0, ',', '.'))
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([])
            ->defaultSort('tanggal_pinjam', 'asc');
    }
}

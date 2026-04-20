<?php

namespace App\Filament\Petugas\Resources\PantauPengembalianResource\Tables;

use App\Models\ActivityLog;
use App\Models\DendaSetting;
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

                        // Info tarif denda aktif (global)
                        $tarifGlobal = DendaSetting::getValue('tarif_per_hari', 5000);
                        $persenRusak = DendaSetting::getValue('persen_rusak', 50);
                        $persenHilang = DendaSetting::getValue('persen_hilang', 100);

                        // Info alat yang dipinjam beserta tarif denda masing-masing
                        $alatInfo = $record->details->map(function ($d) use ($tarifGlobal) {
                            $tarifAlat = $d->alat->denda_per_hari ?? $tarifGlobal;
                            return $d->alat->nama_alat . ' (Rp ' . number_format($d->alat->harga_satuan, 0, ',', '.') . ' × ' . $d->quantity . ') — Denda: Rp ' . number_format($tarifAlat, 0, ',', '.') . '/hari';
                        })->join("\n");

                        $fields[] = \Filament\Forms\Components\Placeholder::make('alat_info')
                            ->label('Alat Dipinjam & Tarif Denda')
                            ->content(fn () => new \Illuminate\Support\HtmlString(
                                '<div style="font-size:0.85rem;">' .
                                $record->details->map(function ($d) use ($tarifGlobal, $persenRusak, $persenHilang) {
                                    $tarifAlat = $d->alat->denda_per_hari ?? $tarifGlobal;
                                    $pRusak = $d->alat->persen_rusak ?? $persenRusak;
                                    $pHilang = $d->alat->persen_hilang ?? $persenHilang;
                                    $hasCustom = ($d->alat->denda_per_hari !== null || $d->alat->persen_rusak !== null || $d->alat->persen_hilang !== null);
                                    $badge = $hasCustom ? '<span style="background:#dbeafe;color:#1e40af;padding:1px 6px;border-radius:4px;font-size:0.7rem;font-weight:600;">Khusus</span>' : '<span style="background:#f3f4f6;color:#6b7280;padding:1px 6px;border-radius:4px;font-size:0.7rem;font-weight:600;">Global</span>';
                                    return '<div style="margin-bottom:4px;">• <strong>' . e($d->alat->nama_alat) . '</strong> (×' . $d->quantity . ') — Terlambat: Rp ' . number_format($tarifAlat, 0, ',', '.') . '/hari, Rusak: ' . $pRusak . '%, Hilang: ' . $pHilang . '% ' . $badge . '</div>';
                                })->join('') .
                                '</div>'
                            ));

                        $fields[] = \Filament\Forms\Components\Placeholder::make('tarif_info')
                            ->label('Tarif Denda Global (Fallback)')
                            ->content("Terlambat: Rp " . number_format($tarifGlobal, 0, ',', '.') . "/hari | Rusak: {$persenRusak}% | Hilang: {$persenHilang}%");

                        $fields[] = DatePicker::make('tanggal_kembali')
                            ->label('Tanggal Kembali')
                            ->required()
                            ->default(now())
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) use ($record, $tarifGlobal) {
                                if (!$state) return;
                                $tanggalKembali = \Carbon\Carbon::parse($state);
                                $rencanaKembali = $record->rencana_kembali;
                                $daysLate = 0;
                                if ($tanggalKembali->gt($rencanaKembali)) {
                                    $daysLate = $tanggalKembali->diffInDays($rencanaKembali);
                                }

                                // Calculate per-item late fine
                                $dendaKeterlambatan = 0;
                                foreach ($record->details as $detail) {
                                    $tarifAlat = $detail->alat->denda_per_hari ?? $tarifGlobal;
                                    $dendaKeterlambatan += $daysLate * $tarifAlat * $detail->quantity;
                                }

                                $set('denda_keterlambatan', number_format($dendaKeterlambatan, 0, ',', '.'));
                                $set('hari_terlambat', $daysLate . ' hari');
                            });

                        $fields[] = TextInput::make('hari_terlambat')
                            ->label('Hari Terlambat')
                            ->default(function () use ($record) {
                                $days = now()->gt($record->rencana_kembali) ? now()->diffInDays($record->rencana_kembali) : 0;
                                return $days . ' hari';
                            })
                            ->disabled()
                            ->dehydrated(false);

                        $fields[] = TextInput::make('denda_keterlambatan')
                            ->label('Denda Keterlambatan (Rp)')
                            ->default(function () use ($record, $tarifGlobal) {
                                $days = now()->gt($record->rencana_kembali) ? now()->diffInDays($record->rencana_kembali) : 0;
                                $total = 0;
                                foreach ($record->details as $detail) {
                                    $tarifAlat = $detail->alat->denda_per_hari ?? $tarifGlobal;
                                    $total += $days * $tarifAlat * $detail->quantity;
                                }
                                return number_format($total, 0, ',', '.');
                            })
                            ->disabled()
                            ->dehydrated(false);

                        $fields[] = Select::make('kondisi_barang')
                            ->label('Kondisi Barang')
                            ->options([
                                'baik' => "Baik — Rp 0 (Tidak ada denda)",
                                'rusak' => "Rusak — denda kerusakan per barang",
                                'hilang' => "Hilang — denda kehilangan per barang",
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) use ($record, $persenRusak, $persenHilang) {
                                $denda = 0;
                                foreach ($record->details as $detail) {
                                    $hargaItem = $detail->alat->harga_satuan * $detail->quantity;
                                    $persen = match ($state) {
                                        'rusak' => $detail->alat->persen_rusak ?? $persenRusak,
                                        'hilang' => $detail->alat->persen_hilang ?? $persenHilang,
                                        default => 0,
                                    };
                                    $denda += $hargaItem * ($persen / 100);
                                }
                                $set('denda_kerusakan', number_format($denda, 0, ',', '.'));
                            });

                        $fields[] = TextInput::make('denda_kerusakan')
                            ->label('Denda Kerusakan (Rp)')
                            ->default('0')
                            ->disabled()
                            ->dehydrated(false);

                        $fields[] = TextInput::make('denda_tambahan')
                            ->label('Denda Tambahan / Manual (Rp)')
                            ->numeric()
                            ->default(0)
                            ->placeholder('Masukkan nominal denda tambahan jika ada')
                            ->helperText('Denda manual di luar keterlambatan & kerusakan (misal: kehilangan aksesoris, dll)');

                        $fields[] = Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->placeholder('Keterangan tambahan (opsional)')
                            ->rows(3);

                        return $fields;
                    })
                    ->modalSubmitActionLabel('Konfirmasi')
                    ->modalCancelActionLabel('Batal')
                    ->action(function ($record, array $data) {
                        // Read settings
                        $tarifGlobal = DendaSetting::getValue('tarif_per_hari', 5000);
                        $persenRusak = DendaSetting::getValue('persen_rusak', 50);
                        $persenHilang = DendaSetting::getValue('persen_hilang', 100);

                        // Calculate denda keterlambatan per-barang
                        $tanggalKembali = \Carbon\Carbon::parse($data['tanggal_kembali']);
                        $rencanaKembali = $record->rencana_kembali;
                        $daysLate = 0;
                        if ($tanggalKembali->gt($rencanaKembali)) {
                            $daysLate = $tanggalKembali->diffInDays($rencanaKembali);
                        }

                        $dendaKeterlambatan = 0;
                        foreach ($record->details as $detail) {
                            $tarifAlat = $detail->alat->denda_per_hari ?? $tarifGlobal;
                            $dendaKeterlambatan += $daysLate * $tarifAlat * $detail->quantity;
                        }

                        // Calculate denda kerusakan per-barang
                        $dendaKerusakan = 0;
                        foreach ($record->details as $detail) {
                            $hargaItem = $detail->alat->harga_satuan * $detail->quantity;
                            $persen = match ($data['kondisi_barang']) {
                                'rusak' => $detail->alat->persen_rusak ?? $persenRusak,
                                'hilang' => $detail->alat->persen_hilang ?? $persenHilang,
                                default => 0,
                            };
                            $dendaKerusakan += $hargaItem * ($persen / 100);
                        }

                        $dendaTambahan = (float) ($data['denda_tambahan'] ?? 0);

                        $totalDenda = $dendaKeterlambatan + $dendaKerusakan + $dendaTambahan;

                        // Create pengembalian record - always belum_bayar if denda > 0, needs confirmation
                        Pengembalian::create([
                            'peminjaman_id' => $record->id,
                            'tanggal_kembali' => $data['tanggal_kembali'],
                            'total_denda' => $totalDenda,
                            'denda_keterlambatan' => $dendaKeterlambatan,
                            'denda_kerusakan' => $dendaKerusakan,
                            'denda_tambahan' => $dendaTambahan,
                            'kondisi_barang' => $data['kondisi_barang'],
                            'keterangan' => $data['keterangan'] ?? null,
                            'status_pembayaran' => $totalDenda > 0 ? 'belum_bayar' : 'lunas',
                        ]);

                        // Update peminjaman status
                        $record->update(['status' => 'dikembalikan']);

                        // Manual activity log for this important action
                        ActivityLog::log(
                            action: 'pengembalian_diproses',
                            description: "Pengembalian diproses oleh petugas untuk peminjaman {$record->nomor_peminjaman}. Denda terlambat: Rp " . number_format($dendaKeterlambatan, 0, ',', '.') . " ({$daysLate} hari), Denda kerusakan: Rp " . number_format($dendaKerusakan, 0, ',', '.') . " (kondisi: {$data['kondisi_barang']}), Denda tambahan: Rp " . number_format($dendaTambahan, 0, ',', '.') . ". Total: Rp " . number_format($totalDenda, 0, ',', '.'),
                            modelType: Pengembalian::class,
                            modelId: null,
                            properties: [
                                'peminjaman_id' => $record->id,
                                'nomor_peminjaman' => $record->nomor_peminjaman,
                                'hari_terlambat' => $daysLate,
                                'denda_keterlambatan' => $dendaKeterlambatan,
                                'denda_kerusakan' => $dendaKerusakan,
                                'denda_tambahan' => $dendaTambahan,
                                'total_denda' => $totalDenda,
                                'kondisi_barang' => $data['kondisi_barang'],
                            ],
                        );

                        Notification::make()
                            ->title('Pengembalian berhasil diproses')
                            ->body(
                                "Denda Terlambat ({$daysLate} hari): Rp " . number_format($dendaKeterlambatan, 0, ',', '.') .
                                "\nDenda Kerusakan: Rp " . number_format($dendaKerusakan, 0, ',', '.') .
                                ($dendaTambahan > 0 ? "\nDenda Tambahan: Rp " . number_format($dendaTambahan, 0, ',', '.') : '') .
                                "\nTotal: Rp " . number_format($totalDenda, 0, ',', '.') .
                                ($totalDenda > 0 ? "\n\nStatus: Belum Bayar — perlu konfirmasi pembayaran." : '')
                            )
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([])
            ->defaultSort('tanggal_pinjam', 'asc');
    }
}

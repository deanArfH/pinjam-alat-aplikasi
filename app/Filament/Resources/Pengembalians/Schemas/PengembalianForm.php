<?php

namespace App\Filament\Resources\Pengembalians\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PengembalianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('peminjaman_id')
                ->label('Nomor Peminjaman')
                ->relationship('peminjaman', 'nomor_peminjaman')
                ->searchable()
                ->preload()
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, \Filament\Schemas\Components\Utilities\Set $set) {
                    if ($state) {
                         $peminjaman = \App\Models\Peminjaman::find($state);
                         if ($peminjaman) {
                            // Hitung keterlambatan awal
                            $tanggalKembali = now();
                            $rencanaKembali = $peminjaman->rencana_kembali;
                            $daysLate = 0;

                            if ($tanggalKembali > $rencanaKembali) {
                                $daysLate = $tanggalKembali->diffInDays($rencanaKembali);
                            }
                            // $set('days_late_display', $daysLate . ' hari'); // Optional display

                            // Populate item details for calculation
                            $items = $peminjaman->details->map(function ($detail) {
                                return [
                                    'alat_id' => $detail->alat_id,
                                    'nama_alat' => $detail->alat->nama_alat,
                                    'harga_satuan' => $detail->alat->harga_satuan,
                                    'quantity' => $detail->quantity,
                                    'kondisi_pengembalian' => 'baik', // Default
                                ];
                            })->toArray();
                            $set('return_items', $items);
                            
                            // Trigger recalculation
                            self::calculateDenda($set, $daysLate, $items);
                         }
                    }
                }),

            DatePicker::make('tanggal_kembali')
                ->label('Tanggal Kembali')
                ->required()
                ->default(now())
                ->live()
                ->afterStateUpdated(function ($state, \Filament\Schemas\Components\Utilities\Get $get, \Filament\Schemas\Components\Utilities\Set $set) {
                    $peminjamanId = $get('peminjaman_id');
                    if ($peminjamanId && $state) {
                        $peminjaman = \App\Models\Peminjaman::find($peminjamanId);
                        if ($peminjaman) {
                             $rencanaKembali = $peminjaman->rencana_kembali;
                             $tanggalKembali = \Carbon\Carbon::parse($state);
                             $daysLate = 0;
                             if ($tanggalKembali > $rencanaKembali) {
                                 // Difference in days, standard absolute difference
                                 $daysLate = $tanggalKembali->diffInDays($rencanaKembali);
                             }
                             
                             $items = $get('return_items') ?? [];
                             self::calculateDenda($set, $daysLate, $items);
                        }
                    }
                }),

            TextInput::make('total_denda')
                ->label('Total Denda')
                ->required()
                ->numeric()
                ->prefix('Rp')
                ->default(0)
                ->readOnly(), // Auto-calculated

            Select::make('status_pembayaran')
                ->label('Status Pembayaran')
                ->options([
                    'belum_bayar' => 'Belum Bayar',
                    'pending_konfirmasi' => 'Menunggu Konfirmasi',
                    'lunas' => 'Lunas',
                ])
                ->default('belum_bayar')
                ->required()
                ->disabled()
                ->dehydrated(true)
                ->helperText('Status pembayaran hanya bisa diubah melalui tombol "Konfirmasi Lunas" di halaman list.'),

            // Temporary repeater for calculation (not saved to DB directly in this structure)
            // We use 'dehydrated' => false to prevent saving, but we need the data to calculate.
            \Filament\Schemas\Components\Section::make('Kondisi Barang')
                ->schema([
                    \Filament\Forms\Components\Repeater::make('return_items')
                        ->label('Cek Kondisi Barang')
                        ->schema([
                            TextInput::make('nama_alat')
                                ->label('Alat')
                                ->disabled()
                                ->dehydrated(false),
                            
                            TextInput::make('quantity')
                                ->label('Qty')
                                ->disabled()
                                ->dehydrated(false),

                             TextInput::make('harga_satuan')
                                ->label('Harga')
                                ->disabled()
                                ->dehydrated(false)
                                ->prefix('Rp'),

                            Select::make('kondisi_pengembalian')
                                ->label('Kondisi')
                                ->options([
                                    'baik' => 'Baik',
                                    'rusak' => 'Rusak (Denda 50%)',
                                    'hilang' => 'Hilang (Denda 100%)',
                                ])
                                ->default('baik')
                                ->live()
                                ->afterStateUpdated(function ($state, \Filament\Schemas\Components\Utilities\Get $get, \Filament\Schemas\Components\Utilities\Set $set) {
                                     // Recalculate total
                                     // Get all items from the repeater state
                                     // This is tricky inside a repeater row. We need to trigger a global recalculation.
                                     // We can use $get('../../return_items') to get the array.
                                     $allItems = $get('../../return_items');
                                     $peminjamanId = $get('../../peminjaman_id');
                                     $tanggalKembali = \Carbon\Carbon::parse($get('../../tanggal_kembali'));
                                     
                                     $daysLate = 0;
                                     if ($peminjamanId) {
                                         $peminjaman = \App\Models\Peminjaman::find($peminjamanId);
                                         if ($peminjaman && $tanggalKembali > $peminjaman->rencana_kembali) {
                                             $daysLate = $tanggalKembali->diffInDays($peminjaman->rencana_kembali);
                                         }
                                     }

                                     self::calculateDenda($set, $daysLate, $allItems, true); // True for "from inside repeater"
                                })
                        ])
                        ->addable(false)
                        ->deletable(false)
                        ->reorderable(false)
                        ->columnSpanFull()
                        ->dehydrated(false) // Do not try to save this to 'pengembalians' table
                ])
        ]);
    }

    // Helper to calculate fines
    public static function calculateDenda($set, $daysLate, $items, $isInsideRepeater = false) {
        $globalLateFee = \App\Models\DendaSetting::getValue('tarif_per_hari', 5000);
        $persenRusak = \App\Models\DendaSetting::getValue('persen_rusak', 50);
        $persenHilang = \App\Models\DendaSetting::getValue('persen_hilang', 100);

        // Calculate late fee per-item (uses item's custom rate or global)
        $totalLateFee = 0;
        $totalItemFine = 0;
        if (is_array($items)) {
            foreach ($items as $item) {
                $price = floatval($item['harga_satuan'] ?? 0);
                $qty = intval($item['quantity'] ?? 0);
                $condition = $item['kondisi_pengembalian'] ?? 'baik';
                $alatId = $item['alat_id'] ?? null;

                // Per-item late fee
                $itemLateFee = $globalLateFee;
                $alat = null;
                if ($alatId) {
                    $alat = \App\Models\Alat::find($alatId);
                    if ($alat && $alat->denda_per_hari !== null) {
                        $itemLateFee = (float) $alat->denda_per_hari;
                    }
                }
                $totalLateFee += ($daysLate * $itemLateFee * $qty);

                // Damage/loss fine (per-item percentage)
                if ($condition === 'rusak') {
                    $persen = ($alat && $alat->persen_rusak !== null) ? (float) $alat->persen_rusak : $persenRusak;
                    $totalItemFine += ($price * $qty * ($persen / 100));
                } elseif ($condition === 'hilang') {
                    $persen = ($alat && $alat->persen_hilang !== null) ? (float) $alat->persen_hilang : $persenHilang;
                    $totalItemFine += ($price * $qty * ($persen / 100));
                }
            }
        }

        $grandTotal = $totalLateFee + $totalItemFine;
        
        // If called from inside repeater, we need to set '../../total_denda'
        if ($isInsideRepeater) {
             $set('../../total_denda', $grandTotal);
        } else {
             $set('total_denda', $grandTotal);
        }
    }
}

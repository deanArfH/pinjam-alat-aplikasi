<x-filament-panels::page>
    <style>
        .summary-grid { display: grid; gap: 1rem; }
        .summary-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .summary-card { text-align: center; padding: 1rem; border-radius: 0.75rem; border: 1px solid; }
        .summary-card .card-label { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
        .summary-card .card-value { font-size: 1.5rem; font-weight: 700; margin-top: 0.25rem; }
        .card-blue { background: linear-gradient(135deg, #eff6ff, #dbeafe); border-color: #bfdbfe; }
        .card-blue .card-label { color: #2563eb; } .card-blue .card-value { color: #1d4ed8; }
        .card-red { background: linear-gradient(135deg, #fef2f2, #fee2e2); border-color: #fecaca; }
        .card-red .card-label { color: #dc2626; } .card-red .card-value { color: #b91c1c; }
        .card-green { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border-color: #bbf7d0; }
        .card-green .card-label { color: #16a34a; } .card-green .card-value { color: #15803d; }

        .tarif-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .tarif-card { padding: 0.75rem; border-radius: 0.5rem; border: 1px solid; }
        .tarif-blue { background: #eff6ff; border-color: #bfdbfe; }
        .tarif-blue span:first-child { color: #2563eb; font-weight: 500; }
        .tarif-blue span:last-child { color: #1d4ed8; font-weight: 700; }
        .tarif-yellow { background: #fefce8; border-color: #fde68a; }
        .tarif-yellow span:first-child { color: #d97706; font-weight: 500; }
        .tarif-yellow span:last-child { color: #b45309; font-weight: 700; }
        .tarif-red { background: #fef2f2; border-color: #fecaca; }
        .tarif-red span:first-child { color: #dc2626; font-weight: 500; }
        .tarif-red span:last-child { color: #b91c1c; font-weight: 700; }

        .report-table { width: 100%; border-collapse: collapse; font-size: 0.8rem; border: 2px solid #d1d5db; }
        .report-table thead th {
            background: linear-gradient(135deg, #4f46e5, #4338ca); color: white; padding: 0.75rem 0.625rem;
            text-align: left; font-size: 0.7rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.03em; border: 1px solid #3730a3; white-space: nowrap;
        }
        .report-table tbody td { padding: 0.625rem; border: 1px solid #e5e7eb; }
        .report-table tbody tr:nth-child(even) { background-color: #f9fafb; }
        .report-table tbody tr:hover { background-color: #eef2ff; }
        .report-table tfoot td { padding: 0.625rem; background: #f3f4f6; font-weight: 700; border: 1px solid #d1d5db; border-top: 2px solid #9ca3af; }

        .badge-status { display: inline-flex; align-items: center; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; border: 1px solid; }
        .badge-baik { background: #dcfce7; color: #166534; border-color: #86efac; }
        .badge-rusak { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
        .badge-hilang { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
        .badge-lunas { background: #dcfce7; color: #166534; border-color: #86efac; }
        .badge-belum { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
        .badge-menunggu { background: #fef3c7; color: #92400e; border-color: #fcd34d; }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: ui-monospace, monospace; font-size: 0.75rem; }
        .font-bold { font-weight: 700; }
        .empty-row { text-align: center; padding: 2rem !important; color: #9ca3af; font-style: italic; }
    </style>

    <div class="space-y-6">
        @php $data = $this->getData(); @endphp

        {{-- Summary Cards --}}
        <div class="summary-grid summary-grid-3">
            <x-filament::section>
                <div class="summary-card card-blue" style="border: none; padding: 0.5rem;">
                    <div class="card-label">Total Denda</div>
                    <div class="card-value">Rp {{ number_format($data['totalDenda'], 0, ',', '.') }}</div>
                </div>
            </x-filament::section>
            <x-filament::section>
                <div class="summary-card card-red" style="border: none; padding: 0.5rem;">
                    <div class="card-label">Belum Bayar</div>
                    <div class="card-value">Rp {{ number_format($data['totalBelumBayar'], 0, ',', '.') }}</div>
                </div>
            </x-filament::section>
            <x-filament::section>
                <div class="summary-card card-green" style="border: none; padding: 0.5rem;">
                    <div class="card-label">Sudah Lunas</div>
                    <div class="card-value">Rp {{ number_format($data['totalLunas'], 0, ',', '.') }}</div>
                </div>
            </x-filament::section>
        </div>

        {{-- Setting Info --}}
        <x-filament::section>
            <x-slot name="heading">⚙️ Tarif Denda Aktif</x-slot>
            <div class="tarif-grid">
                <div class="tarif-card tarif-blue">
                    <span>Tarif per Hari (Global): </span>
                    <span>Rp {{ number_format($data['tarifPerHari'], 0, ',', '.') }}</span>
                </div>
                <div class="tarif-card tarif-yellow">
                    <span>Denda Rusak: </span>
                    <span>{{ $data['persenRusak'] }}%</span>
                </div>
                <div class="tarif-card tarif-red">
                    <span>Denda Hilang: </span>
                    <span>{{ $data['persenHilang'] }}%</span>
                </div>
            </div>
        </x-filament::section>

        {{-- Table --}}
        <x-filament::section>
            <x-slot name="heading">📋 Daftar Pengembalian dengan Denda</x-slot>
            <div style="overflow-x: auto;">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>No. Pengembalian</th>
                            <th>Peminjam</th>
                            <th>Tanggal Kembali</th>
                            <th class="text-center">Kondisi</th>
                            <th class="text-right">Denda Terlambat</th>
                            <th class="text-right">Denda Kerusakan</th>
                            <th class="text-right">Total</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['records'] as $i => $record)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="font-mono">{{ $record->nomor_pengembalian ?? '-' }}</td>
                            <td style="font-weight: 500;">{{ $record->peminjaman->user->name ?? '-' }}</td>
                            <td>{{ $record->tanggal_kembali ? $record->tanggal_kembali->format('d M Y') : '-' }}</td>
                            <td class="text-center">
                                <span class="badge-status badge-{{ $record->kondisi_barang ?? 'baik' }}">{{ ucfirst($record->kondisi_barang ?? '-') }}</span>
                            </td>
                            <td class="text-right" style="font-variant-numeric: tabular-nums;">Rp {{ number_format($record->denda_keterlambatan ?? 0, 0, ',', '.') }}</td>
                            <td class="text-right" style="font-variant-numeric: tabular-nums;">Rp {{ number_format($record->denda_kerusakan ?? 0, 0, ',', '.') }}</td>
                            <td class="text-right font-bold" style="font-variant-numeric: tabular-nums;">Rp {{ number_format($record->total_denda ?? 0, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($record->status_pembayaran === 'lunas')
                                    <span class="badge-status badge-lunas">✅ Lunas</span>
                                @elseif($record->status_pembayaran === 'pending_konfirmasi')
                                    <span class="badge-status badge-menunggu">⏳ Menunggu</span>
                                @else
                                    <span class="badge-status badge-belum">❌ Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="empty-row">Tidak ada data denda.</td></tr>
                        @endforelse
                    </tbody>
                    @if(count($data['records']) > 0)
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-right">Total:</td>
                            <td class="text-right" style="font-variant-numeric: tabular-nums;">Rp {{ number_format(collect($data['records'])->sum('denda_keterlambatan'), 0, ',', '.') }}</td>
                            <td class="text-right" style="font-variant-numeric: tabular-nums;">Rp {{ number_format(collect($data['records'])->sum('denda_kerusakan'), 0, ',', '.') }}</td>
                            <td class="text-right font-bold" style="font-variant-numeric: tabular-nums;">Rp {{ number_format(collect($data['records'])->sum('total_denda'), 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>

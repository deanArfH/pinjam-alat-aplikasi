<x-filament-panels::page>
    <style>
        .laporan-filter { display: grid; grid-template-columns: 1fr 1fr auto 1fr; gap: 1rem; align-items: end; }
        .laporan-filter label { display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.25rem; }
        .laporan-filter input[type="date"] { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 0.875rem; }
        .laporan-filter .btn-reset { display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.5rem 1rem; background: #f3f4f6; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 0.875rem; cursor: pointer; font-weight: 500; }
        .laporan-filter .btn-reset:hover { background: #e5e7eb; }
        .laporan-filter .filter-info { font-size: 0.8rem; color: #6b7280; }

        .summary-grid { display: grid; gap: 1rem; }
        .summary-grid-5 { grid-template-columns: repeat(5, 1fr); }
        .summary-grid-4 { grid-template-columns: repeat(4, 1fr); }
        .summary-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .summary-card {
            text-align: center; padding: 1rem; border-radius: 0.75rem; border: 1px solid;
        }
        .summary-card .card-label { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
        .summary-card .card-value { font-size: 1.5rem; font-weight: 700; margin-top: 0.25rem; }

        .card-blue { background: linear-gradient(135deg, #eff6ff, #dbeafe); border-color: #bfdbfe; }
        .card-blue .card-label { color: #2563eb; }
        .card-blue .card-value { color: #1d4ed8; }
        .card-yellow { background: linear-gradient(135deg, #fefce8, #fef3c7); border-color: #fde68a; }
        .card-yellow .card-label { color: #d97706; }
        .card-yellow .card-value { color: #b45309; }
        .card-green { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border-color: #bbf7d0; }
        .card-green .card-label { color: #16a34a; }
        .card-green .card-value { color: #15803d; }
        .card-red { background: linear-gradient(135deg, #fef2f2, #fee2e2); border-color: #fecaca; }
        .card-red .card-label { color: #dc2626; }
        .card-red .card-value { color: #b91c1c; }
        .card-indigo { background: linear-gradient(135deg, #eef2ff, #e0e7ff); border-color: #c7d2fe; }
        .card-indigo .card-label { color: #4f46e5; }
        .card-indigo .card-value { color: #4338ca; }
        .card-gray { background: linear-gradient(135deg, #f9fafb, #f3f4f6); border-color: #e5e7eb; }
        .card-gray .card-label { color: #6b7280; }
        .card-gray .card-value { color: #374151; }

        .report-table {
            width: 100%; border-collapse: collapse; font-size: 0.8rem;
            border: 2px solid #d1d5db; border-radius: 0.5rem; overflow: hidden;
        }
        .report-table thead th {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white; padding: 0.75rem 0.625rem; text-align: left;
            font-size: 0.7rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.03em; border: 1px solid #1e40af;
            white-space: nowrap;
        }
        .report-table.purple thead th {
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            border-color: #3730a3;
        }
        .report-table tbody td {
            padding: 0.625rem; border: 1px solid #e5e7eb;
        }
        .report-table tbody tr:nth-child(even) { background-color: #f9fafb; }
        .report-table tbody tr:hover { background-color: #eff6ff; }
        .report-table tfoot td {
            padding: 0.625rem; background: #f3f4f6;
            font-weight: 700; border: 1px solid #d1d5db;
            border-top: 2px solid #9ca3af;
        }

        .badge-status {
            display: inline-flex; align-items: center; padding: 0.2rem 0.6rem;
            border-radius: 9999px; font-size: 0.7rem; font-weight: 600;
            border: 1px solid;
        }
        .badge-pending { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
        .badge-disetujui { background: #dcfce7; color: #166534; border-color: #86efac; }
        .badge-ditolak { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
        .badge-dikembalikan { background: #dbeafe; color: #1e40af; border-color: #93c5fd; }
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
        .alat-badge {
            display: inline-block; font-size: 0.7rem; background: #dbeafe; color: #1e40af;
            padding: 0.125rem 0.5rem; border-radius: 0.375rem; margin: 0.125rem;
            font-weight: 500;
        }
        .empty-row { text-align: center; padding: 2rem !important; color: #9ca3af; font-style: italic; }
        .section-gap { margin-top: 1.5rem; }

        @media (max-width: 768px) {
            .laporan-filter { grid-template-columns: 1fr 1fr; }
            .summary-grid-5 { grid-template-columns: repeat(3, 1fr); }
            .summary-grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
    </style>

    <div class="space-y-6">
        @php $data = $this->getData(); @endphp

        {{-- Date Filter --}}
        <x-filament::section>
            <x-slot name="heading">🔍 Filter Laporan</x-slot>
            <div class="laporan-filter">
                <div>
                    <label>Dari Tanggal</label>
                    <input type="date" wire:model.live="startDate" />
                </div>
                <div>
                    <label>Sampai Tanggal</label>
                    <input type="date" wire:model.live="endDate" />
                </div>
                <div>
                    <button wire:click="resetFilter" class="btn-reset">🔄 Reset</button>
                </div>
                <div class="filter-info">
                    @if($data['startDate'] && $data['endDate'])
                        📅 Periode: <strong>{{ \Carbon\Carbon::parse($data['startDate'])->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($data['endDate'])->format('d M Y') }}</strong>
                    @else
                        Menampilkan semua data
                    @endif
                </div>
            </div>
        </x-filament::section>

        {{-- Peminjaman Summary --}}
        <x-filament::section>
            <x-slot name="heading">📊 Ringkasan Peminjaman</x-slot>
            <div class="summary-grid summary-grid-5">
                <div class="summary-card card-blue">
                    <div class="card-label">Total</div>
                    <div class="card-value">{{ $data['totalPeminjaman'] }}</div>
                </div>
                <div class="summary-card card-yellow">
                    <div class="card-label">Pending</div>
                    <div class="card-value">{{ $data['peminjamanPending'] }}</div>
                </div>
                <div class="summary-card card-green">
                    <div class="card-label">Disetujui</div>
                    <div class="card-value">{{ $data['peminjamanDisetujui'] }}</div>
                </div>
                <div class="summary-card card-red">
                    <div class="card-label">Ditolak</div>
                    <div class="card-value">{{ $data['peminjamanDitolak'] }}</div>
                </div>
                <div class="summary-card card-indigo">
                    <div class="card-label">Dikembalikan</div>
                    <div class="card-value">{{ $data['peminjamanDikembalikan'] }}</div>
                </div>
            </div>
        </x-filament::section>

        {{-- Pengembalian & Denda Summary --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <x-filament::section>
                <x-slot name="heading">📦 Ringkasan Pengembalian</x-slot>
                <div class="summary-grid summary-grid-4">
                    <div class="summary-card card-gray">
                        <div class="card-label">Total</div>
                        <div class="card-value">{{ $data['totalPengembalian'] }}</div>
                    </div>
                    <div class="summary-card card-green">
                        <div class="card-label">Baik</div>
                        <div class="card-value">{{ $data['kondisiBaik'] }}</div>
                    </div>
                    <div class="summary-card card-yellow">
                        <div class="card-label">Rusak</div>
                        <div class="card-value">{{ $data['kondisiRusak'] }}</div>
                    </div>
                    <div class="summary-card card-red">
                        <div class="card-label">Hilang</div>
                        <div class="card-value">{{ $data['kondisiHilang'] }}</div>
                    </div>
                </div>
            </x-filament::section>

            <x-filament::section>
                <x-slot name="heading">💰 Ringkasan Denda</x-slot>
                <div class="summary-grid summary-grid-3">
                    <div class="summary-card card-blue">
                        <div class="card-label">Total Denda</div>
                        <div class="card-value" style="font-size: 1.1rem;">Rp {{ number_format($data['totalDenda'], 0, ',', '.') }}</div>
                    </div>
                    <div class="summary-card card-red">
                        <div class="card-label">Belum Bayar</div>
                        <div class="card-value" style="font-size: 1.1rem;">Rp {{ number_format($data['totalBelumBayar'], 0, ',', '.') }}</div>
                    </div>
                    <div class="summary-card card-green">
                        <div class="card-label">Lunas</div>
                        <div class="card-value" style="font-size: 1.1rem;">Rp {{ number_format($data['totalLunas'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </x-filament::section>
        </div>

        {{-- Daftar Peminjaman --}}
        <x-filament::section>
            <x-slot name="heading">📋 Daftar Peminjaman</x-slot>
            <div style="overflow-x: auto;">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>No. Peminjaman</th>
                            <th>Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Rencana Kembali</th>
                            <th>Alat</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['peminjamans'] as $i => $peminjaman)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="font-mono">{{ $peminjaman->nomor_peminjaman }}</td>
                            <td style="font-weight: 500;">{{ $peminjaman->user->name ?? '-' }}</td>
                            <td>{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $peminjaman->rencana_kembali?->format('d M Y') ?? '-' }}</td>
                            <td>
                                @foreach($peminjaman->details as $detail)
                                    <span class="alat-badge">{{ $detail->alat->nama_alat ?? '?' }} ({{ $detail->quantity }})</span>
                                @endforeach
                            </td>
                            <td class="text-center">
                                <span class="badge-status badge-{{ $peminjaman->status }}">
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="empty-row">Tidak ada data peminjaman pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                    @if($data['peminjamans']->count() > 0)
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-right">Total Data:</td>
                            <td class="text-center">{{ $data['totalPeminjaman'] }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </x-filament::section>

        {{-- Daftar Pengembalian --}}
        <x-filament::section>
            <x-slot name="heading">🔄 Daftar Pengembalian</x-slot>
            <div style="overflow-x: auto;">
                <table class="report-table purple">
                    <thead>
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>No. Pengembalian</th>
                            <th>No. Peminjaman</th>
                            <th>Peminjam</th>
                            <th>Tgl Kembali</th>
                            <th class="text-center">Kondisi</th>
                            <th class="text-right">Denda Terlambat</th>
                            <th class="text-right">Denda Kerusakan</th>
                            <th class="text-right">Total Denda</th>
                            <th class="text-center">Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['pengembalians'] as $i => $record)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="font-mono">{{ $record->nomor_pengembalian ?? '-' }}</td>
                            <td class="font-mono">{{ $record->peminjaman->nomor_peminjaman ?? '-' }}</td>
                            <td style="font-weight: 500;">{{ $record->peminjaman->user->name ?? '-' }}</td>
                            <td>{{ $record->tanggal_kembali ? $record->tanggal_kembali->format('d M Y') : '-' }}</td>
                            <td class="text-center">
                                <span class="badge-status badge-{{ $record->kondisi_barang ?? 'baik' }}">
                                    {{ ucfirst($record->kondisi_barang ?? '-') }}
                                </span>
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
                        <tr><td colspan="10" class="empty-row">Tidak ada data pengembalian pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                    @if($data['pengembalians']->count() > 0)
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-right">Total:</td>
                            <td class="text-right" style="font-variant-numeric: tabular-nums;">Rp {{ number_format($data['pengembalians']->sum('denda_keterlambatan'), 0, ',', '.') }}</td>
                            <td class="text-right" style="font-variant-numeric: tabular-nums;">Rp {{ number_format($data['pengembalians']->sum('denda_kerusakan'), 0, ',', '.') }}</td>
                            <td class="text-right font-bold" style="font-variant-numeric: tabular-nums;">Rp {{ number_format($data['pengembalians']->sum('total_denda'), 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman & Pengembalian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #1a56db;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 12px;
        }
        .filter-info {
            margin-bottom: 15px;
            padding: 8px 12px;
            background: #f0f4ff;
            border: 1px solid #c7d2fe;
            border-radius: 4px;
            font-size: 11px;
            color: #4338ca;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1a56db;
            margin: 25px 0 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #1a56db;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .summary-table td {
            width: 20%;
            text-align: center;
            padding: 10px 8px;
            border: 1px solid #d1d5db;
        }
        .summary-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
        }
        .text-primary { color: #1a56db; }
        .text-success { color: #16a34a; }
        .text-danger { color: #dc2626; }
        .text-warning { color: #d97706; }
        .text-info { color: #0891b2; }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        table.data-table th {
            background-color: #1a56db;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 10px;
            border: 1px solid #1544b0;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        table.data-table td {
            padding: 6px;
            border: 1px solid #d1d5db;
            font-size: 10px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f9fafb;
        }
        table.data-table tr:hover {
            background-color: #eff6ff;
        }
        table.data-table tfoot td {
            background-color: #f3f4f6;
            font-weight: bold;
            border-top: 2px solid #9ca3af;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success { background-color: #dcfce7; color: #16a34a; border: 1px solid #86efac; }
        .badge-danger { background-color: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }
        .badge-warning { background-color: #fef3c7; color: #d97706; border: 1px solid #fcd34d; }
        .badge-info { background-color: #e0f2fe; color: #0891b2; border: 1px solid #67e8f9; }
        .badge-gray { background-color: #f3f4f6; color: #6b7280; border: 1px solid #d1d5db; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #d1d5db;
            padding-top: 10px;
        }
        .no-print { }
        @media print {
            .no-print { display: none; }
            body { padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PEMINJAMAN & PENGEMBALIAN ALAT</h1>
        <p>Tanggal Cetak: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <button onclick="window.print()" class="no-print" style="margin-bottom: 15px; padding: 8px 16px; cursor: pointer; background: #1a56db; color: white; border: none; border-radius: 4px; font-size: 12px;">Cetak Laporan</button>

    @if(isset($startDate) && isset($endDate) && $startDate && $endDate)
    <div class="filter-info">
        📅 Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong>
    </div>
    @endif

    {{-- Peminjaman Summary --}}
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Peminjaman</div>
                <div class="summary-value text-primary">{{ $totalPeminjaman }}</div>
            </td>
            <td>
                <div class="summary-label">Pending</div>
                <div class="summary-value text-warning">{{ $peminjamanPending }}</div>
            </td>
            <td>
                <div class="summary-label">Disetujui</div>
                <div class="summary-value text-success">{{ $peminjamanDisetujui }}</div>
            </td>
            <td>
                <div class="summary-label">Ditolak</div>
                <div class="summary-value text-danger">{{ $peminjamanDitolak }}</div>
            </td>
            <td>
                <div class="summary-label">Dikembalikan</div>
                <div class="summary-value text-info">{{ $peminjamanDikembalikan }}</div>
            </td>
        </tr>
    </table>

    {{-- Denda Summary --}}
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Denda</div>
                <div class="summary-value text-primary">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Belum Bayar</div>
                <div class="summary-value text-danger">Rp {{ number_format($totalBelumBayar, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Lunas</div>
                <div class="summary-value text-success">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    {{-- Peminjaman Table --}}
    <div class="section-title">Daftar Peminjaman</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Peminjaman</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Alat</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjamans as $i => $peminjaman)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $peminjaman->nomor_peminjaman }}</td>
                <td>{{ $peminjaman->user->name ?? '-' }}</td>
                <td>{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                <td>{{ $peminjaman->rencana_kembali?->format('d M Y') ?? '-' }}</td>
                <td>
                    @foreach($peminjaman->details as $detail)
                        {{ $detail->alat->nama_alat ?? '?' }} ({{ $detail->quantity }}){{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </td>
                <td class="text-center">
                    <span class="badge
                        {{ $peminjaman->status === 'pending' ? 'badge-warning' : '' }}
                        {{ $peminjaman->status === 'disetujui' ? 'badge-success' : '' }}
                        {{ $peminjaman->status === 'ditolak' ? 'badge-danger' : '' }}
                        {{ $peminjaman->status === 'dikembalikan' ? 'badge-info' : '' }}
                    ">{{ ucfirst($peminjaman->status) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 15px; color: #999;">Tidak ada data peminjaman.</td>
            </tr>
            @endforelse
        </tbody>
        @if($peminjamans->count() > 0)
        <tfoot>
            <tr>
                <td colspan="6" class="text-right">Total Data:</td>
                <td class="text-center">{{ $peminjamans->count() }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    {{-- Pengembalian Table --}}
    <div class="section-title">Daftar Pengembalian</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Pengembalian</th>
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
            @forelse ($pengembalians as $i => $record)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $record->nomor_pengembalian }}</td>
                <td>{{ $record->peminjaman->user->name ?? '-' }}</td>
                <td>{{ $record->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge
                        {{ $record->kondisi_barang === 'baik' ? 'badge-success' : '' }}
                        {{ $record->kondisi_barang === 'rusak' ? 'badge-warning' : '' }}
                        {{ $record->kondisi_barang === 'hilang' ? 'badge-danger' : '' }}
                    ">{{ ucfirst($record->kondisi_barang ?? '-') }}</span>
                </td>
                <td class="text-right">Rp {{ number_format($record->denda_keterlambatan ?? 0, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($record->denda_kerusakan ?? 0, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($record->total_denda ?? 0, 0, ',', '.') }}</td>
                <td class="text-center">
                    <span class="badge {{ $record->status_pembayaran === 'lunas' ? 'badge-success' : ($record->status_pembayaran === 'pending_konfirmasi' ? 'badge-warning' : 'badge-danger') }}">
                        {{ $record->status_pembayaran === 'lunas' ? 'Lunas' : ($record->status_pembayaran === 'pending_konfirmasi' ? 'Menunggu' : 'Belum Bayar') }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 15px; color: #999;">Tidak ada data pengembalian.</td>
            </tr>
            @endforelse
        </tbody>
        @if($pengembalians->count() > 0)
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">Total:</td>
                <td class="text-right">Rp {{ number_format($pengembalians->sum('denda_keterlambatan'), 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($pengembalians->sum('denda_kerusakan'), 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($pengembalians->sum('total_denda'), 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d M Y H:i:s') }}<br>
        Oleh: {{ auth()->user()->name ?? 'Sistem' }}
    </div>
</body>
</html>

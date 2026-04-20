<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Denda</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
            font-size: 22px;
            color: #1a56db;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 13px;
        }
        .setting-info {
            margin-bottom: 15px;
            padding: 8px 12px;
            background: #f0f4ff;
            border: 1px solid #c7d2fe;
            border-radius: 4px;
            font-size: 11px;
            color: #4338ca;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .summary-table td {
            width: 33%;
            text-align: center;
            padding: 12px 10px;
            border: 1px solid #d1d5db;
        }
        .summary-label {
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table.data-table th {
            background-color: #1a56db;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 11px;
            border: 1px solid #1544b0;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        table.data-table td {
            padding: 7px 6px;
            border: 1px solid #d1d5db;
            font-size: 11px;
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
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background-color: #dcfce7; color: #16a34a; border: 1px solid #86efac; }
        .badge-danger { background-color: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }
        .badge-warning { background-color: #fef3c7; color: #d97706; border: 1px solid #fcd34d; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            color: #666;
            border-top: 1px solid #d1d5db;
            padding-top: 10px;
        }
        .no-print { }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DENDA PEMINJAMAN ALAT</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($dari_tanggal)->format('d M Y') }} — {{ \Carbon\Carbon::parse($sampai_tanggal)->format('d M Y') }}</p>
    </div>

    <button onclick="window.print()" class="no-print" style="margin-bottom: 15px; padding: 8px 16px; cursor: pointer; background: #1a56db; color: white; border: none; border-radius: 4px; font-size: 12px;">Cetak Laporan</button>

    <div class="setting-info">
        ⚙️ Tarif denda terlambat: <strong>Rp {{ number_format($tarifPerHari, 0, ',', '.') }}/hari</strong> (tarif global) |
        Denda rusak: <strong>{{ $persenRusak }}%</strong> |
        Denda hilang: <strong>{{ $persenHilang }}%</strong>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Denda</div>
                <div class="summary-value" style="color: #1a56db;">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Belum Bayar</div>
                <div class="summary-value" style="color: #dc2626;">Rp {{ number_format($totalBelumBayar, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Sudah Lunas</div>
                <div class="summary-value" style="color: #16a34a;">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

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
                <th class="text-right">Total</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $i => $record)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $record->nomor_pengembalian }}</td>
                <td>{{ $record->peminjaman->user->name ?? '-' }}</td>
                <td>{{ $record->tanggal_kembali->format('d M Y') }}</td>
                <td class="text-center">
                    <span class="badge {{ $record->kondisi_barang === 'baik' ? 'badge-success' : ($record->kondisi_barang === 'rusak' ? 'badge-warning' : 'badge-danger') }}">
                        {{ ucfirst($record->kondisi_barang ?? '-') }}
                    </span>
                </td>
                <td class="text-right">Rp {{ number_format($record->denda_keterlambatan, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($record->denda_kerusakan, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($record->total_denda, 0, ',', '.') }}</td>
                <td class="text-center">
                    <span class="badge {{ $record->status_pembayaran === 'lunas' ? 'badge-success' : ($record->status_pembayaran === 'pending_konfirmasi' ? 'badge-warning' : 'badge-danger') }}">
                        {{ $record->status_pembayaran === 'lunas' ? 'Lunas' : ($record->status_pembayaran === 'pending_konfirmasi' ? 'Menunggu' : 'Belum Bayar') }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 20px; color: #999;">Tidak ada data denda pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        @if($records->count() > 0)
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">Total:</td>
                <td class="text-right">Rp {{ number_format($records->sum('denda_keterlambatan'), 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($records->sum('denda_kerusakan'), 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($records->sum('total_denda'), 0, ',', '.') }}</td>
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

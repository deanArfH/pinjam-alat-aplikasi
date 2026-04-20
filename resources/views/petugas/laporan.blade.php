<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            font-size: 20px;
            color: #1a56db;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background-color: #1a56db;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
            border: 1px solid #1544b0;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        tr:hover {
            background-color: #eff6ff;
        }
        tfoot td {
            background-color: #f3f4f6;
            font-weight: bold;
            border-top: 2px solid #9ca3af;
        }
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
        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #d1d5db;
            padding-top: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMINJAMAN ALAT</h2>
        <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <button onclick="window.print()" class="no-print" style="margin-bottom: 15px; padding: 8px 16px; cursor: pointer; background: #1a56db; color: white; border: none; border-radius: 4px; font-size: 12px;">Cetak Laporan</button>

    @if(isset($startDate) && isset($endDate) && $startDate && $endDate)
    <div class="filter-info">
        📅 Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong>
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Status</th>
                <th>Alat (Jumlah)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $index => $peminjaman)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $peminjaman->user->name ?? 'N/A' }}</td>
                <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($peminjaman->rencana_kembali)->format('d-m-Y') }}</td>
                <td style="text-align: center;">
                    <span class="badge
                        {{ $peminjaman->status === 'pending' ? 'badge-warning' : '' }}
                        {{ $peminjaman->status === 'disetujui' ? 'badge-success' : '' }}
                        {{ $peminjaman->status === 'ditolak' ? 'badge-danger' : '' }}
                        {{ $peminjaman->status === 'dikembalikan' ? 'badge-info' : '' }}
                    ">{{ ucfirst($peminjaman->status) }}</span>
                </td>
                <td>
                    <ul style="margin: 0; padding-left: 20px;">
                    @foreach($peminjaman->details as $detail)
                        <li>{{ $detail->alat->nama_alat ?? 'Unknown' }} ({{ $detail->quantity }})</li>
                    @endforeach
                    </ul>
                </td>
            </tr>
            @endforeach
        </tbody>
        @if($peminjamans->count() > 0)
        <tfoot>
            <tr>
                <td colspan="5" style="text-align: right;">Total Data:</td>
                <td style="text-align: center;">{{ $peminjamans->count() }}</td>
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

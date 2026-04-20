<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\DendaSetting;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function print(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Peminjaman::with(['user', 'details.alat'])->latest();
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_pinjam', [
                \Carbon\Carbon::parse($startDate)->startOfDay(),
                \Carbon\Carbon::parse($endDate)->endOfDay(),
            ]);
        }
        $peminjamans = $query->get();

        return view('petugas.laporan', compact('peminjamans', 'startDate', 'endDate'));
    }

    public function exportWord(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Peminjaman::with(['user', 'details.alat'])->latest();
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_pinjam', [
                \Carbon\Carbon::parse($startDate)->startOfDay(),
                \Carbon\Carbon::parse($endDate)->endOfDay(),
            ]);
        }
        $peminjamans = $query->get();

        return response()
            ->view('petugas.laporan', compact('peminjamans', 'startDate', 'endDate'))
            ->withHeaders([
                'Content-Type' => 'application/vnd.ms-word',
                'Content-Disposition' => 'attachment; filename=laporan-peminjaman.doc',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }

    public function printDenda(Request $request)
    {
        $data = $this->getDendaData($request);

        return view('pdf.laporan-denda', $data);
    }

    public function exportDendaWord(Request $request)
    {
        $data = $this->getDendaData($request);

        return response()
            ->view('pdf.laporan-denda', $data)
            ->withHeaders([
                'Content-Type' => 'application/vnd.ms-word',
                'Content-Disposition' => 'attachment; filename=laporan-denda-' . now()->format('Y-m-d') . '.doc',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }

    private function getDendaData(Request $request): array
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.details.alat'])
            ->where('total_denda', '>', 0)
            ->orderBy('tanggal_kembali', 'desc');

        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_kembali', [
                \Carbon\Carbon::parse($startDate)->startOfDay(),
                \Carbon\Carbon::parse($endDate)->endOfDay(),
            ]);
        }

        $records = $query->get();

        return [
            'records' => $records,
            'totalDenda' => $records->sum('total_denda'),
            'totalBelumBayar' => $records->where('status_pembayaran', 'belum_bayar')->sum('total_denda'),
            'totalLunas' => $records->where('status_pembayaran', 'lunas')->sum('total_denda'),
            'tarifPerHari' => DendaSetting::getValue('tarif_per_hari', 5000),
            'persenRusak' => DendaSetting::getValue('persen_rusak', 50),
            'persenHilang' => DendaSetting::getValue('persen_hilang', 100),
            'dari_tanggal' => $startDate,
            'sampai_tanggal' => $endDate,
        ];
    }

    public function printKeseluruhan(Request $request)
    {
        $data = $this->getKeseluruhanData($request);

        return view('pdf.laporan-keseluruhan', $data);
    }

    public function exportKeseluruhanWord(Request $request)
    {
        $data = $this->getKeseluruhanData($request);

        return response()
            ->view('pdf.laporan-keseluruhan', $data)
            ->withHeaders([
                'Content-Type' => 'application/vnd.ms-word',
                'Content-Disposition' => 'attachment; filename=laporan-keseluruhan-' . now()->format('Y-m-d') . '.doc',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }

    private function getKeseluruhanData(Request $request): array
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $peminjamanQuery = Peminjaman::with(['user', 'details.alat'])->latest();
        $pengembalianQuery = Pengembalian::with(['peminjaman.user', 'peminjaman.details.alat'])
            ->orderBy('tanggal_kembali', 'desc');

        if ($startDate && $endDate) {
            $peminjamanQuery->whereBetween('tanggal_pinjam', [
                \Carbon\Carbon::parse($startDate)->startOfDay(),
                \Carbon\Carbon::parse($endDate)->endOfDay(),
            ]);
            $pengembalianQuery->whereBetween('tanggal_kembali', [
                \Carbon\Carbon::parse($startDate)->startOfDay(),
                \Carbon\Carbon::parse($endDate)->endOfDay(),
            ]);
        }

        $peminjamans = $peminjamanQuery->get();
        $pengembalians = $pengembalianQuery->get();

        $pengembalianDenganDenda = $pengembalians->where('total_denda', '>', 0);

        return [
            'peminjamans' => $peminjamans,
            'pengembalians' => $pengembalians,
            'totalPeminjaman' => $peminjamans->count(),
            'peminjamanPending' => $peminjamans->where('status', 'pending')->count(),
            'peminjamanDisetujui' => $peminjamans->where('status', 'disetujui')->count(),
            'peminjamanDitolak' => $peminjamans->where('status', 'ditolak')->count(),
            'peminjamanDikembalikan' => $peminjamans->where('status', 'dikembalikan')->count(),
            'totalDenda' => $pengembalianDenganDenda->sum('total_denda'),
            'totalBelumBayar' => $pengembalianDenganDenda->where('status_pembayaran', 'belum_bayar')->sum('total_denda'),
            'totalLunas' => $pengembalianDenganDenda->where('status_pembayaran', 'lunas')->sum('total_denda'),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
    }
}

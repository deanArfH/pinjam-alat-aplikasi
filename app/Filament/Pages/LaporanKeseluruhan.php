<?php

namespace App\Filament\Pages;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\DendaSetting;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Livewire\Attributes\Url;

class LaporanKeseluruhan extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationLabel = 'Laporan';
    protected static ?string $title = 'Laporan Peminjaman & Pengembalian';
    protected static ?int $navigationSort = 9;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }

    protected string $view = 'filament.pages.laporan-keseluruhan';

    #[Url]
    public ?string $startDate = null;

    #[Url]
    public ?string $endDate = null;

    public function mount(): void
    {
        $this->startDate = $this->startDate ?? now()->startOfMonth()->format('Y-m-d');
        $this->endDate = $this->endDate ?? now()->format('Y-m-d');
    }

    public function updatedStartDate(): void
    {
        // Livewire reactivity
    }

    public function updatedEndDate(): void
    {
        // Livewire reactivity
    }

    public function resetFilter(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    protected function getHeaderActions(): array
    {
        $queryParams = http_build_query([
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
        ]);

        return [
            Action::make('printLaporan')
                ->label('Cetak / Print')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->url(fn () => route('admin.laporan.print') . '?' . $queryParams, shouldOpenInNewTab: true),

            Action::make('exportWord')
                ->label('Export Word')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->url(fn () => route('admin.laporan.word') . '?' . $queryParams, shouldOpenInNewTab: true),
        ];
    }

    public function getData(): array
    {
        $startDate = $this->startDate ? \Carbon\Carbon::parse($this->startDate)->startOfDay() : null;
        $endDate = $this->endDate ? \Carbon\Carbon::parse($this->endDate)->endOfDay() : null;

        // Peminjaman stats with date filter
        $peminjamanQuery = Peminjaman::with(['user', 'details.alat'])->latest();
        if ($startDate && $endDate) {
            $peminjamanQuery->whereBetween('tanggal_pinjam', [$startDate, $endDate]);
        }
        $allPeminjaman = $peminjamanQuery->get();

        $totalPeminjaman = $allPeminjaman->count();
        $peminjamanPending = $allPeminjaman->where('status', 'pending')->count();
        $peminjamanDisetujui = $allPeminjaman->where('status', 'disetujui')->count();
        $peminjamanDitolak = $allPeminjaman->where('status', 'ditolak')->count();
        $peminjamanDikembalikan = $allPeminjaman->where('status', 'dikembalikan')->count();

        // Pengembalian stats with date filter
        $pengembalianQuery = Pengembalian::with(['peminjaman.user', 'peminjaman.details.alat'])
            ->orderBy('tanggal_kembali', 'desc');
        if ($startDate && $endDate) {
            $pengembalianQuery->whereBetween('tanggal_kembali', [$startDate, $endDate]);
        }
        $allPengembalian = $pengembalianQuery->get();

        $totalPengembalian = $allPengembalian->count();

        // Denda stats
        $pengembalianDenganDenda = $allPengembalian->where('total_denda', '>', 0);
        $totalDenda = $pengembalianDenganDenda->sum('total_denda');
        $totalBelumBayar = $pengembalianDenganDenda->where('status_pembayaran', 'belum_bayar')->sum('total_denda');
        $totalLunas = $pengembalianDenganDenda->where('status_pembayaran', 'lunas')->sum('total_denda');

        // Kondisi stats
        $kondisiBaik = $allPengembalian->where('kondisi_barang', 'baik')->count();
        $kondisiRusak = $allPengembalian->where('kondisi_barang', 'rusak')->count();
        $kondisiHilang = $allPengembalian->where('kondisi_barang', 'hilang')->count();

        return [
            'peminjamans' => $allPeminjaman,
            'pengembalians' => $allPengembalian,
            'totalPeminjaman' => $totalPeminjaman,
            'peminjamanPending' => $peminjamanPending,
            'peminjamanDisetujui' => $peminjamanDisetujui,
            'peminjamanDitolak' => $peminjamanDitolak,
            'peminjamanDikembalikan' => $peminjamanDikembalikan,
            'totalPengembalian' => $totalPengembalian,
            'totalDenda' => $totalDenda,
            'totalBelumBayar' => $totalBelumBayar,
            'totalLunas' => $totalLunas,
            'kondisiBaik' => $kondisiBaik,
            'kondisiRusak' => $kondisiRusak,
            'kondisiHilang' => $kondisiHilang,
            'tarifPerHari' => DendaSetting::getValue('tarif_per_hari', 5000),
            'persenRusak' => DendaSetting::getValue('persen_rusak', 50),
            'persenHilang' => DendaSetting::getValue('persen_hilang', 100),
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ];
    }
}

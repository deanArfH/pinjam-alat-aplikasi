<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use LogsActivity;

    protected $fillable = [
        'nomor_pengembalian',
        'peminjaman_id',
        'tanggal_kembali',
        'total_denda',
        'denda_keterlambatan',
        'denda_kerusakan',
        'denda_tambahan',
        'kondisi_barang',
        'keterangan',
        'status_pembayaran',
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
        'total_denda' => 'decimal:2',
        'denda_keterlambatan' => 'decimal:2',
        'denda_kerusakan' => 'decimal:2',
        'denda_tambahan' => 'decimal:2',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    /**
     * Hitung denda keterlambatan berdasarkan setting per-barang.
     * Setiap alat bisa punya tarif sendiri (alat->denda_per_hari).
     * Jika null, pakai tarif global dari DendaSetting.
     */
    public static function hitungDendaKeterlambatan(Peminjaman $peminjaman, $tanggalKembali): float
    {
        $rencana = $peminjaman->rencana_kembali;
        $kembali = \Carbon\Carbon::parse($tanggalKembali);

        if ($kembali->lte($rencana)) {
            return 0;
        }

        $hariTerlambat = $kembali->diffInDays($rencana);
        $tarifGlobal = DendaSetting::getValue('tarif_per_hari', 5000);

        $totalDenda = 0;
        foreach ($peminjaman->details as $detail) {
            $tarifAlat = $detail->alat->denda_per_hari ?? $tarifGlobal;
            $totalDenda += $hariTerlambat * $tarifAlat * $detail->quantity;
        }

        return $totalDenda;
    }

    /**
     * Hitung denda kerusakan berdasarkan kondisi & setting per-barang.
     * Setiap alat bisa punya persen_rusak/persen_hilang sendiri.
     * Jika null, pakai persen global dari DendaSetting.
     */
    public static function hitungDendaKerusakan(Peminjaman $peminjaman, string $kondisi): float
    {
        if ($kondisi === 'baik') {
            return 0;
        }

        $globalPersenRusak = DendaSetting::getValue('persen_rusak', 50);
        $globalPersenHilang = DendaSetting::getValue('persen_hilang', 100);

        $totalDenda = 0;
        foreach ($peminjaman->details as $detail) {
            $hargaItem = $detail->alat->harga_satuan * $detail->quantity;

            $persen = match ($kondisi) {
                'rusak' => $detail->alat->persen_rusak ?? $globalPersenRusak,
                'hilang' => $detail->alat->persen_hilang ?? $globalPersenHilang,
                default => 0,
            };

            $totalDenda += $hargaItem * ($persen / 100);
        }

        return $totalDenda;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->nomor_pengembalian)) {
                $model->nomor_pengembalian = 'KB-' . date('ymd') . '-' . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}

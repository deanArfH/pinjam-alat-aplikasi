<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $fillable = [
        'nomor_pengembalian',
        'peminjaman_id',
        'tanggal_kembali',
        'total_denda',
        'kondisi_barang',
        'keterangan',
        'status_pembayaran',
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
        'total_denda' => 'decimal:2',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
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

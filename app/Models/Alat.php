<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'kategori_id',
        'nama_alat',
        'stok',
        'harga_satuan',
        'denda_per_hari',
        'persen_rusak',
        'persen_hilang',
        'kondisi_awal',
        'spesifikasi',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'harga_satuan' => 'decimal:2',
            'denda_per_hari' => 'decimal:2',
            'persen_rusak' => 'decimal:2',
            'persen_hilang' => 'decimal:2',
        ];
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function peminjamanDetails()
    {
        return $this->hasMany(PeminjamanDetail::class);
    }
}

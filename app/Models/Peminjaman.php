<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use LogsActivity;

    protected $table = 'peminjamans';

    protected $fillable = [
        'nomor_peminjaman',
        'user_id',
        'tanggal_pinjam',
        'rencana_kembali',
        'keperluan',
        'status',
        'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'rencana_kembali' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(PeminjamanDetail::class);
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->nomor_peminjaman)) {
                $model->nomor_peminjaman = 'PJ-' . date('ymd') . '-' . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}

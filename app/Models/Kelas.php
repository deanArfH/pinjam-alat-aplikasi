<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Major;

class Kelas extends Model
{
    protected $fillable = [
        'major_id',
        'name',
        'level',
        'is_active',
    ];

    public function major()
    {
        return $this->belongsTo(Major::class);
    }
}
    
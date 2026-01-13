<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'no_polisi',
        'jenis_kendaraan', // ✅ INI YANG KURANG
        'merk',
        'model',
        'tahun',
        'warna',
    ];

    /* ================= RELATION ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pajaks()
    {
        return $this->hasMany(Pajak::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pemesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'nomor_identitas',
        'no_hp',
        'kelas_penumpang',
        'tanggal_keberangkatan',
        'jumlah_penumpang',
        'jumlah_lansia',
        'total_bayar',
    ];
}

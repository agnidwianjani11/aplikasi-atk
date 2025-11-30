<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class KasMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'penjualan_id',
        'nama_pelanggan',
        'tanggal',
        'jumlah',
        'keterangan_kas',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}
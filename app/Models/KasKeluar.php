<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'pembelian_id',
        'nama_penerima',
        'tanggal',
        'jumlah',
        'keterangan',
    ];

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class);
    }
}
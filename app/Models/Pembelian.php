<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'tanggal',
        'supplier_id',
        'total_harga',
        'pembayaran',
        'kembalian',
    ];

    public function items()
    {
        return $this->hasMany(PembelianItem::class, 'pembelian_id');
    }

    public function supplier()
{
    return $this->belongsTo(Supplier::class, 'supplier_id');
}
}
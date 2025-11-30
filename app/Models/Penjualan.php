<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'pelanggan_id',
        'sales_id',
        'tanggal_transaksi',
        'keterangan',
        'total',
        'diterima',
    'kembalian'
    ];

    // Relasi ke pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    // Relasi ke sales
    public function sales()
    {
        return $this->belongsTo(Sales::class);
    }

    public function items()
{
    return $this->hasMany(PenjualanItem::class);
}

// Total harga dari semua subtotal item
// public function getTotalHargaAttribute()
// {
//     return $this->items->sum('subtotal');
// }

// // Total item (jumlah qty)
// public function getTotalItemAttribute()
// {
//     return $this->items->sum('qty');
// }

// // Total bayar (sama kayak total)
// public function getTotalBayarAttribute()
// {
//     return $this->total;
// }

// // Diterima & Kembalian (kalau ada)
// public function getDiterimaAttribute()
// {
//     return $this->attributes['diterima'] ?? 0;
// }

// public function getKembalianAttribute()
// {
//     return $this->attributes['kembalian'] ?? 0;
// }

}
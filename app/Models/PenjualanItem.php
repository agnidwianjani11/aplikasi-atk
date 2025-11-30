<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanItem extends Model
{
    protected $fillable = [
        'penjualan_id',    // relasi ke Penjualan
        'product_id',      // id produk
        'qty',             // jumlah
        'harga',           // harga per item
        'disc',            // diskon
        'total'            // subtotal item
    ];

    // Relasi ke Penjualan
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }

    // Relasi ke Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
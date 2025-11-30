<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();

            // Nomor transaksi
            $table->string('kode_transaksi')->unique();

            // Relasi ke pelanggan (ambil data dari master)
            $table->unsignedBigInteger('pelanggan_id')->nullable();

            // Relasi ke sales (ambil data dari master sales)
            $table->unsignedBigInteger('sales_id')->nullable();

            // Tanggal transaksi
            $table->timestamp('tanggal_transaksi')->nullable();

            // Catatan
            $table->text('keterangan')->nullable();

            // Total transaksi
            $table->decimal('total', 15, 2)->default(0);

            $table->timestamps();

            // Foreign key
            $table->foreign('pelanggan_id')
                ->references('id')
                ->on('pelanggans')
                ->onDelete('set null');

            $table->foreign('sales_id')
                ->references('id')
                ->on('sales')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
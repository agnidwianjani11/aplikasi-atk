<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_masuks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penjualan_id')->nullable();
            $table->string('nama_pelanggan')->nullable();
            $table->date('tanggal');
            $table->decimal('jumlah', 15, 2);
            $table->string('keterangan_kas')->nullable();
            $table->timestamps();

            $table->foreign('penjualan_id')
                ->references('id')
                ->on('penjualans')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_masuks');
    }
};
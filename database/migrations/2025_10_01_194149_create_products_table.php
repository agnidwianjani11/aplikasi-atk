<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('kode')->unique();
        $table->string('nama');
        $table->integer('stok')->default(0);
        $table->string('satuan')->default('pcs');
        $table->decimal('harga_beli', 15, 2);
        $table->decimal('harga_jual', 15, 2);
        $table->unsignedBigInteger('supplier_id')->nullable();

        $table->foreign('supplier_id')
              ->references('id')
              ->on('suppliers')
              ->onDelete('set null');

        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

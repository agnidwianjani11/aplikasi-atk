<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('pembelian_items', function (Blueprint $table) {
        $table->renameColumn('harga_beli', 'harga_pokok');
    });
}

public function down()
{
    Schema::table('pembelian_items', function (Blueprint $table) {
        $table->renameColumn('harga_pokok', 'harga_beli');
    });
}

};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('penjualans', function (Blueprint $table) {
        $table->decimal('diterima', 15, 2)->default(0)->after('total');
        $table->decimal('kembalian', 15, 2)->default(0)->after('diterima');
    });
}

public function down()
{
    Schema::table('penjualans', function (Blueprint $table) {
        $table->dropColumn(['diterima', 'kembalian']);
    });
}

};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('penjualans', function (Blueprint $table) {
        $table->foreignId('sales_id')->nullable()->constrained('sales')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('penjualans', function (Blueprint $table) {
        $table->dropForeign(['sales_id']);
        $table->dropColumn('sales_id');
    });
}
};

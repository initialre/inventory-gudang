<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_keluars', function (Blueprint $table) {
            $table->unsignedBigInteger('stock_masuk_id')->nullable()->after('id');
            $table->foreign('stock_masuk_id')->references('id')->on('stock_masuks')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_keluars', function (Blueprint $table) {
            $table->dropForeign(['stock_masuk_id']);
            $table->dropColumn('stock_masuk_id');
        });
    }
};

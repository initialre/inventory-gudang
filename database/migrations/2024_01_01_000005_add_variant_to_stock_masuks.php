<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_masuks', function (Blueprint $table) {
            $table->string('variant_key')->nullable()->after('barang_id');
            $table->index(['barang_id', 'variant_key']);
        });
    }

    public function down(): void
    {
        Schema::table('stock_masuks', function (Blueprint $table) {
            $table->dropIndex(['barang_id', 'variant_key']);
            $table->dropColumn('variant_key');
        });
    }
};


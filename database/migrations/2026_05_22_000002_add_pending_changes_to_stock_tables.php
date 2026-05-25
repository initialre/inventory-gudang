<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_masuks', function (Blueprint $table) {
            $table->json('pending_changes')->nullable()->after('approved_at');
        });

        Schema::table('stock_keluars', function (Blueprint $table) {
            $table->json('pending_changes')->nullable()->after('approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('stock_masuks', function (Blueprint $table) {
            $table->dropColumn('pending_changes');
        });

        Schema::table('stock_keluars', function (Blueprint $table) {
            $table->dropColumn('pending_changes');
        });
    }
};

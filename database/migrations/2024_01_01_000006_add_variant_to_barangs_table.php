<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('variant')->nullable()->after('unit'); // e.g., "SupplierX-Exp202501"
            $table->index('name');
            $table->index(['name', 'variant']);
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropIndex(['name', 'variant']);
            $table->dropIndex('name');
            $table->dropColumn('variant');
        });
    }
};


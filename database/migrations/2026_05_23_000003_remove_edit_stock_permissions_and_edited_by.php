<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_masuks', function (Blueprint $table) {
            if (Schema::hasColumn('stock_masuks', 'edited_by')) {
                $table->dropConstrainedForeignId('edited_by');
            }
        });

        Schema::table('stock_keluars', function (Blueprint $table) {
            if (Schema::hasColumn('stock_keluars', 'edited_by')) {
                $table->dropConstrainedForeignId('edited_by');
            }
        });

        DB::table('users')->select('id', 'permissions')->orderBy('id')->get()->each(function ($user) {
            $permissions = json_decode($user->permissions ?? '[]', true) ?: [];
            unset($permissions['edit_stock'], $permissions['edit_stock_once'], $permissions['edit_stock_repeat']);

            DB::table('users')
                ->where('id', $user->id)
                ->update(['permissions' => json_encode($permissions)]);
        });
    }

    public function down(): void
    {
        Schema::table('stock_masuks', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_masuks', 'edited_by')) {
                $table->foreignId('edited_by')->nullable()->after('pending_changes')->constrained('users')->onDelete('set null');
            }
        });

        Schema::table('stock_keluars', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_keluars', 'edited_by')) {
                $table->foreignId('edited_by')->nullable()->after('pending_changes')->constrained('users')->onDelete('set null');
            }
        });
    }
};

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
            $table->foreignId('edited_by')->nullable()->after('pending_changes')->constrained('users')->onDelete('set null');
        });

        Schema::table('stock_keluars', function (Blueprint $table) {
            $table->foreignId('edited_by')->nullable()->after('pending_changes')->constrained('users')->onDelete('set null');
        });

        $defaults = [
            'staff_gudang' => ['edit_stock_once' => true, 'edit_stock_repeat' => false],
            'admin' => ['edit_stock_once' => true, 'edit_stock_repeat' => false],
            'cost_control' => ['edit_stock_once' => false, 'edit_stock_repeat' => false],
            'super_user' => ['edit_stock_once' => false, 'edit_stock_repeat' => true],
        ];

        DB::table('users')->select('id', 'role', 'permissions')->orderBy('id')->get()->each(function ($user) use ($defaults) {
            $permissions = json_decode($user->permissions ?? '[]', true) ?: [];
            $roleDefaults = $defaults[$user->role] ?? ['edit_stock_once' => false, 'edit_stock_repeat' => false];

            foreach ($roleDefaults as $key => $value) {
                if (!array_key_exists($key, $permissions)) {
                    $permissions[$key] = $value;
                }
            }

            DB::table('users')
                ->where('id', $user->id)
                ->update(['permissions' => json_encode($permissions)]);
        });
    }

    public function down(): void
    {
        Schema::table('stock_masuks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('edited_by');
        });

        Schema::table('stock_keluars', function (Blueprint $table) {
            $table->dropConstrainedForeignId('edited_by');
        });
    }
};

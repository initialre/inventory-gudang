<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('permissions')->nullable()->after('role');
        });

        // Migrasi izin dari role lama ke permissions JSON
        $defaults = [
            'staff_gudang' => [
                'input_stock'   => true,
                'edit_barang'   => true,
                'delete_barang' => true,
                'approve_stock_once' => false,
                'approve_stock_repeat' => false,
                'view_reports'  => true,
                'manage_users'  => false,
            ],
            'admin' => [
                'input_stock'   => true,
                'edit_barang'   => true,
                'delete_barang' => false,
                'approve_stock_once' => true,
                'approve_stock_repeat' => false,
                'view_reports'  => true,
                'manage_users'  => false,
            ],
            'cost_control' => [
                'input_stock'   => false,
                'edit_barang'   => false,
                'delete_barang' => false,
                'approve_stock_once' => false,
                'approve_stock_repeat' => false,
                'view_reports'  => true,
                'manage_users'  => false,
            ],
            'super_user' => [
                'input_stock'   => true,
                'edit_barang'   => true,
                'delete_barang' => true,
                'approve_stock_once' => false,
                'approve_stock_repeat' => true,
                'view_reports'  => true,
                'manage_users'  => true,
            ],
        ];

        foreach ($defaults as $role => $perms) {
            DB::table('users')
                ->where('role', $role)
                ->update(['permissions' => json_encode($perms)]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('permissions');
        });
    }
};

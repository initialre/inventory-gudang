<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enums\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'staff_gudang' => [
                'name' => 'Staff Gudang',
                'permissions' => [
                    'input_stock'   => true,
                    'edit_barang'   => true,
                    'delete_barang' => true,
                    'approve_stock_once' => false,
                    'approve_stock_repeat' => false,
                    'view_reports'  => true,
                    'manage_users'  => false,
                ],
            ],
            'admin' => [
                'name' => 'Admin',
                'permissions' => [
                    'input_stock'   => true,
                    'edit_barang'   => true,
                    'delete_barang' => false,
                    'approve_stock_once' => true,
                    'approve_stock_repeat' => false,
                    'view_reports'  => true,
                    'manage_users'  => false,
                ],
            ],
            'cost_control' => [
                'name' => 'Cost Control',
                'permissions' => [
                    'input_stock'   => false,
                    'edit_barang'   => false,
                    'delete_barang' => false,
                    'approve_stock_once' => false,
                    'approve_stock_repeat' => false,
                    'view_reports'  => true,
                    'manage_users'  => false,
                ],
            ],
            'super_user' => [
                'name' => 'Super User (Teknisi)',
                'permissions' => [
                    'input_stock'   => true,
                    'edit_barang'   => true,
                    'delete_barang' => true,
                    'approve_stock_once' => false,
                    'approve_stock_repeat' => true,
                    'view_reports'  => true,
                    'manage_users'  => true,
                ],
            ],
        ];

        foreach ($roles as $roleValue => $data) {
            User::updateOrCreate(
                ['email' => $roleValue . '@inven1.test'],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => Role::from($roleValue),
                    'permissions' => $data['permissions'],
                ]
            );
        }
    }
}


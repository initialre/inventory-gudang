<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public function stockMasuks()
    {
        return $this->hasMany(StockMasuk::class);
    }

    public function stockKeluars()
    {
        return $this->hasMany(StockKeluar::class);
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permissions',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'permissions'       => 'array',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ─── Daftar semua permission yang dikenali ───────────────────────────
    public static array $allPermissions = [
        'input_stock'          => 'Input Stock Masuk & Keluar',
        'edit_barang'          => 'Edit / Tambah Barang',
        'delete_barang'        => 'Hapus Barang',
        'approve_stock_once'   => 'Approve / Reject Stock 1x',
        'approve_stock_repeat' => 'Approve / Reject Stock Berulang',
        'view_reports'         => 'Lihat Laporan',
        'manage_users'         => 'Kelola Users',
    ];

    // ─── Cek satu permission ────────────────────────────────────────────
    public function can($permission, $arguments = []): bool
    {
        if ($this->isSuperUser()) {
            return true;
        }

        $perms = $this->permissions ?? [];

        if ($permission === 'approve_stock') {
            return !empty($perms['approve_stock'])
                || !empty($perms['approve_stock_once'])
                || !empty($perms['approve_stock_repeat']);
        }

        if ($permission === 'approve_stock_repeat') {
            return !empty($perms['approve_stock_repeat']);
        }

        return !empty($perms[$permission]);
    }

    public function isSuperUser(): bool
    {
        return in_array($this->role, ['super_user', 'Super User'], true);
    }

    // ─── Shortcut helpers (kompatibel dengan blade lama) ────────────────
    public function canInputStock(): bool   { return $this->can('input_stock'); }
    public function canEditBarang(): bool   { return $this->can('edit_barang'); }
    public function canDeleteBarang(): bool { return $this->can('delete_barang'); }
    public function canApproveStock(): bool { return $this->can('approve_stock'); }
    public function canApproveStockRepeat(): bool { return $this->can('approve_stock_repeat'); }
    public function canViewReports(): bool  { return $this->can('view_reports'); }
    public function canManageUsers(): bool  { return $this->can('manage_users'); }

    public function canApproveStockRecord($stock): bool
    {
        if (!$this->canApproveStock()) {
            return false;
        }

        if ($this->canApproveStockRepeat()) {
            return true;
        }

        if (!empty($stock->pending_changes['_requires_repeat_approval'])) {
            return false;
        }

        if ((int) ($stock->pending_changes['_edited_by'] ?? 0) === (int) $this->id) {
            return false;
        }

        return (int) ($stock->approved_by ?? 0) !== (int) $this->id;
    }

    // Label role tetap ada untuk tampilan
    public function roleLabel(): string
    {
        return match($this->role) {
            'super_user'   => 'Super User',
            'admin'        => 'Admin',
            'cost_control' => 'Cost Control',
            'staff_gudang' => 'Staff Gudang',
            default        => ucfirst($this->role ?? '-'),
        };
    }
}

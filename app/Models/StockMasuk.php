<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockMasuk extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'barang_id', 'variant_key', 'quantity', 'price_per_unit', 'total_price',
        'entry_date', 'expiry_date', 'supplier_id', 'notes', 'user_id',
        'status', 'approved_by', 'approved_at', 'approval_action', 'department', 'pending_changes'
    ];

    protected $casts = [
        'entry_date' => 'date',
        'expiry_date' => 'date',
        'price_per_unit' => 'decimal:2',
        'total_price' => 'decimal:2',
        'approved_at' => 'datetime',
        'pending_changes' => 'array',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getStatusLabelAttribute()
    {
        return [
            'pending' => 'belum diedit',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak'
        ][$this->approval_action ?? $this->status] ?? '-';
    }
}


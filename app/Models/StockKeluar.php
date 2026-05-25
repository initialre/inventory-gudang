<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockKeluar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['barang_id', 'quantity_out', 'out_date', 'purpose', 'user_id', 'notes', 'status', 'approved_by', 'approved_at', 'approval_action', 'expiry_date', 'department', 'stock_masuk_id', 'pending_changes'];

    protected $casts = [
        'out_date'    => 'date',
        'expiry_date' => 'date',
        'approved_at' => 'datetime',
        'pending_changes' => 'array',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function sourceBatch()
    {
        return $this->belongsTo(StockMasuk::class, 'stock_masuk_id');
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'barcode', 'unit', 'supplier_id', 'variant', 'kode_barang', 'department'];

    protected static function booted()
    {
        static::creating(function ($barang) {
            if (empty($barang->kode_barang)) {
                $firstLetter = Str::upper(Str::substr($barang->name, 0, 1));
                $lastBarang = self::where('kode_barang', 'like', $firstLetter . '%')
                    ->orderBy('kode_barang', 'desc')
                    ->first();
                if ($lastBarang) {
                    $lastNumber = (int)substr($lastBarang->kode_barang, 1);
                    $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
                } else {
                    $newNumber = '001';
                }
                $barang->kode_barang = $firstLetter . $newNumber;
            }
        });
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockMasuks()
    {
        return $this->hasMany(StockMasuk::class);
    }

    public function stockKeluars()
    {
        return $this->hasMany(StockKeluar::class);
    }

    public function getCurrentStockAttribute()
    {
        $masuk  = StockMasuk::where('barang_id', $this->id)->sum('quantity');
        $keluar = StockKeluar::where('barang_id', $this->id)
                    ->where('status', 'approved')
                    ->sum('quantity_out');
        return $masuk - $keluar;
    }

    public function getNearestExpiredAttribute()
    {
        $expiry = $this->stockMasuks()
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', now())
            ->whereRaw("quantity - COALESCE((SELECT SUM(quantity_out) FROM stock_keluars WHERE stock_keluars.stock_masuk_id = stock_masuks.id AND stock_keluars.status = 'approved' AND stock_keluars.deleted_at IS NULL), 0) > 0")
            ->orderBy('expiry_date', 'asc')
            ->value('expiry_date');
        
        return $expiry ? \Carbon\Carbon::parse($expiry) : null;
    }
}

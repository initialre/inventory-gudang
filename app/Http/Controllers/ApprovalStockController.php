<?php

namespace App\Http\Controllers;

use App\Models\StockKeluar;
use App\Models\StockMasuk;

class ApprovalStockController extends Controller
{
    public function index()
    {
        $stockMasuks = StockMasuk::with(['barang', 'supplier', 'user', 'approvedBy'])
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhereNotNull('pending_changes');
            })
            ->latest()
            ->paginate(10, ['*'], 'masuk_page');

        $stockKeluars = StockKeluar::with(['barang', 'user', 'approvedBy'])
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhereNotNull('pending_changes');
            })
            ->latest()
            ->paginate(10, ['*'], 'keluar_page');

        return view('inventory.approvals.index', compact('stockMasuks', 'stockKeluars'));
    }
}

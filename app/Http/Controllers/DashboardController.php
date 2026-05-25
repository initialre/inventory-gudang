<?php

namespace App\Http\Controllers;

use App\Models\StockKeluar;
use App\Models\StockMasuk;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $cards = [
            [
                'title' => $user->canEditBarang() ? 'Kelola Barang' : 'Daftar Barang',
                'description' => $user->canEditBarang()
                    ? 'Lihat, tambah, dan ubah data barang.'
                    : 'Lihat daftar barang dan detail stock.',
                'route' => 'inventory.barang.index',
                'color' => 'blue',
                'visible' => true,
            ],
            [
                'title' => 'Stock Masuk',
                'description' => 'Input dan pantau riwayat barang masuk.',
                'route' => 'inventory.stock-masuks.index',
                'color' => 'green',
                'visible' => $user->canInputStock() || $user->canApproveStock(),
            ],
            [
                'title' => 'Stock Keluar',
                'description' => 'Input dan pantau riwayat barang keluar.',
                'route' => 'inventory.stock-keluars.index',
                'color' => 'red',
                'visible' => $user->canInputStock() || $user->canApproveStock(),
            ],
            [
                'title' => 'Approval Stock',
                'description' => 'Periksa transaksi stock yang masih pending.',
                'route' => 'inventory.approvals.stock',
                'color' => 'orange',
                'visible' => $user->canApproveStock(),
            ],
            [
                'title' => 'Laporan Bulanan',
                'description' => 'Lihat rekap stock masuk, keluar, saldo, dan nilai masuk per bulan.',
                'route' => 'inventory.reports.monthly',
                'color' => 'purple',
                'visible' => $user->canViewReports(),
            ],
            [
                'title' => 'Laporan Barang',
                'description' => 'Lihat laporan barang, harian, bulanan, dan supplier.',
                'route' => 'inventory.reports.barang',
                'color' => 'indigo',
                'visible' => $user->canViewReports(),
            ],
            [
                'title' => 'Kelola Users',
                'description' => 'Tambah user dan atur hak akses checkbox.',
                'route' => 'inventory.superuser.users',
                'color' => 'slate',
                'visible' => $user->canManageUsers(),
            ],
        ];

        $cards = collect($cards)->where('visible', true)->values();

        $expiringStocks = $this->expiringStockRows();

        return view('inventory.dashboard.index', compact('user', 'cards', 'expiringStocks'));
    }

    private function expiringStockRows()
    {
        $stocks = StockMasuk::with('barang')
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addMonths(3)->toDateString())
            ->where('quantity', '>', 0)
            ->orderBy('expiry_date')
            ->orderBy('id')
            ->get()
            ->groupBy('barang_id');

        return $stocks
            ->flatMap(function ($barangStocks, $barangId) {
                $unassignedUsed = StockKeluar::where('barang_id', $barangId)
                    ->whereNull('stock_masuk_id')
                    ->where('status', 'approved')
                    ->sum('quantity_out');

                $availableBatches = $barangStocks
                    ->map(function ($stockMasuk) {
                        $usedFromThisBatch = StockKeluar::where('stock_masuk_id', $stockMasuk->id)
                            ->where('status', 'approved')
                            ->sum('quantity_out');

                        $stockMasuk->available = $stockMasuk->quantity - $usedFromThisBatch;

                        return $stockMasuk;
                    })
                    ->filter(fn ($stockMasuk) => $stockMasuk->available > 0)
                    ->values();

                if ($unassignedUsed > 0) {
                    $availableBatches = $availableBatches
                        ->map(function ($stockMasuk) use (&$unassignedUsed) {
                            if ($unassignedUsed <= 0) {
                                return $stockMasuk;
                            }

                            $deducted = min($stockMasuk->available, $unassignedUsed);
                            $stockMasuk->available -= $deducted;
                            $unassignedUsed -= $deducted;

                            return $stockMasuk;
                        })
                        ->filter(fn ($stockMasuk) => $stockMasuk->available > 0)
                        ->values();
                }

                return $availableBatches
                    ->groupBy(fn ($stockMasuk) => $stockMasuk->expiry_date->format('Y-m-d'))
                    ->map(function ($stocksByExpiry) {
                        $first = $stocksByExpiry->first();

                        return (object) [
                            'barang' => $first->barang,
                            'qty' => $stocksByExpiry->sum('available'),
                            'expiry_date' => $first->expiry_date,
                        ];
                    });
            })
            ->sortBy('expiry_date')
            ->values();
    }
}

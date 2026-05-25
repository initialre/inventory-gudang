<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\StockMasuk;
use App\Models\StockKeluar;
use Carbon\Carbon;

class BarangController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            // Hanya user dengan permission edit_barang yang bisa store/update/destroy
            $restrictedRoutes = ['inventory.barang.store', 'inventory.barang.update', 'inventory.barang.destroy'];
            if (in_array($request->route()->getName(), $restrictedRoutes)) {
                if (!auth()->user()->canEditBarang()) {
                    abort(403, 'Anda tidak memiliki akses untuk mengubah data barang.');
                }
            }
            // Hapus barang butuh permission tambahan
            if ($request->route()->getName() === 'inventory.barang.destroy') {
                if (!auth()->user()->canDeleteBarang()) {
                    abort(403, 'Anda tidak memiliki akses untuk menghapus barang.');
                }
            }
            return $next($request);
        });
    }



    public function index(Request $request)
    {
        $query = Barang::with('supplier');
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }


        $barangs = $query->addSelect([
            'current_stock' => StockMasuk::selectRaw("SUM(quantity) - COALESCE((SELECT SUM(sk.quantity_out) FROM stock_keluars sk WHERE sk.barang_id = stock_masuks.barang_id AND sk.status = 'approved' AND sk.deleted_at IS NULL), 0)")
                ->from('stock_masuks')
                ->whereColumn('stock_masuks.barang_id', 'barangs.id')
                ->whereNull('stock_masuks.deleted_at')
                ->groupBy('stock_masuks.barang_id'),
            'stock_bulan_lalu' => StockMasuk::selectRaw("SUM(quantity) - COALESCE((SELECT SUM(sk.quantity_out) FROM stock_keluars sk WHERE sk.barang_id = stock_masuks.barang_id AND sk.status = 'approved' AND sk.deleted_at IS NULL), 0)")
                ->from('stock_masuks')
                ->whereColumn('stock_masuks.barang_id', 'barangs.id')
                ->whereNull('stock_masuks.deleted_at')
                ->where('stock_masuks.entry_date', '<', Carbon::now()->startOfMonth()->toDateString())
                ->groupBy('stock_masuks.barang_id')
        ])->orderByRaw("
            COALESCE(
                (SELECT MIN(sm.expiry_date) FROM stock_masuks sm 
                 WHERE sm.barang_id = barangs.id 
                 AND sm.expiry_date IS NOT NULL
                 AND sm.quantity - COALESCE((SELECT SUM(sk.quantity_out) FROM stock_keluars sk WHERE sk.stock_masuk_id = sm.id AND sk.status = 'approved' AND sk.deleted_at IS NULL), 0) > 0),
                '9999-12-31'
            ),
            name ASC
        ")->paginate(20);


        return view('inventory.barang.index', compact('barangs'));
    }



    public function create()
    {
        $suppliers = Supplier::all();
        return view('inventory.barang.create', compact('suppliers'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:20',
            'department' => 'nullable|string|max:50',
            'new_department' => 'nullable|string|max:50',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'supplier_name' => 'nullable|string|max:255',
            'initial_stock_quantity' => 'integer|min:0',
            'initial_expiry_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request) {
            $supplier_id = null;
            if ($request->filled('supplier_name')) {
                $supplier = Supplier::firstOrCreate(
                    ['name' => trim($request->supplier_name)],
                    ['contact' => '']
                );
                $supplier_id = $supplier->id;
            } elseif ($request->filled('supplier_id')) {
                $supplier_id = $request->supplier_id;
            }

            // Handle department - use new department if provided, otherwise use selected
            $department = $request->filled('new_department') ? $request->new_department : $request->department;

            $barang = Barang::create([
                'name' => $request->name,
                'unit' => $request->unit,
                'department' => $department,
                'supplier_id' => $supplier_id,
            ]);

            if (($request->initial_stock_quantity ?? 0) > 0) {
                StockMasuk::create([
                    'barang_id' => $barang->id,
                    'quantity' => $request->initial_stock_quantity,
                    'price_per_unit' => 0,
                    'total_price' => 0,
                    'entry_date' => now()->format('Y-m-d'),
                    'expiry_date' => $request->initial_expiry_date,
                    'user_id' => auth()->id(),
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);
            }
        });

        $action = $request->input('action', 'save');
        if ($action === 'save_new') {
            return redirect()->route('inventory.barang.create')->with('success', 'Barang berhasil disimpan. Tambah lagi?');
        }

        return redirect()->route('inventory.barang.index')->with('success', 'Barang + stok awal berhasil disimpan.');
    }


    public function show(Barang $barang, Request $request)
    {
        $dateRules = [
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date',
        ];

        if ($request->filled('from_date')) {
            $dateRules['to_date'] .= '|after_or_equal:from_date';
        }

        $request->validate($dateRules);

        $fromDate = $request->filled('from_date') ? $request->from_date : null;
        $toDate = $request->filled('to_date') ? $request->to_date : null;

        $stockInQuery = $barang->stockMasuks()->with('supplier');
        $stockOutQuery = $barang->stockKeluars();
        $stockInDateRangeFilter = function ($query) use ($fromDate, $toDate) {
            if ($fromDate) {
                $query->whereDate('entry_date', '>=', $fromDate);
            }
            if ($toDate) {
                $query->whereDate('entry_date', '<=', $toDate);
            }
        };
        $stockOutDateRangeFilter = function ($query) use ($fromDate, $toDate) {
            if ($fromDate) {
                $query->whereDate('out_date', '>=', $fromDate);
            }
            if ($toDate) {
                $query->whereDate('out_date', '<=', $toDate);
            }
        };

        if ($fromDate) {
            $stockInQuery->whereDate('entry_date', '>=', $fromDate);
            $stockOutQuery->whereDate('out_date', '>=', $fromDate);
        }
        if ($toDate) {
            $stockInQuery->whereDate('entry_date', '<=', $toDate);
            $stockOutQuery->whereDate('out_date', '<=', $toDate);
        }

        $detailStockMasuk = (clone $stockInQuery)->sum('quantity');
        $detailStockKeluar = (clone $stockOutQuery)
            ->where('status', 'approved')
            ->sum('quantity_out');
        $detailCurrentStock = $detailStockMasuk - $detailStockKeluar;

        $stockRows = $barang->stockMasuks()
            ->select('id', 'expiry_date', 'quantity', 'entry_date')
            ->where('quantity', '>', 0)
            ->tap($stockInDateRangeFilter)
            ->orderBy('expiry_date')
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get()
            ->map(function ($stock) use ($stockOutDateRangeFilter) {
                $used = StockKeluar::where('stock_masuk_id', $stock->id)
                    ->where('status', 'approved')
                    ->tap($stockOutDateRangeFilter)
                    ->sum('quantity_out');

                return (object) [
                    'expiry_date' => $stock->expiry_date,
                    'total_qty' => $stock->quantity,
                    'out_qty' => $used,
                    'available' => max(0, $stock->quantity - $used),
                ];
            });

        $unassignedUsed = StockKeluar::where('barang_id', $barang->id)
            ->whereNull('stock_masuk_id')
            ->where('status', 'approved')
            ->tap($stockOutDateRangeFilter)
            ->sum('quantity_out');

        if ($unassignedUsed > 0) {
            $stockRows = $stockRows->map(function ($stock) use (&$unassignedUsed) {
                if ($unassignedUsed <= 0) {
                    return $stock;
                }

                $deducted = min($stock->available, $unassignedUsed);
                $stock->available -= $deducted;
                $stock->out_qty += $deducted;
                $unassignedUsed -= $deducted;

                return $stock;
            });
        }

        $stockByExpiry = $stockRows
            ->groupBy(fn ($stock) => $stock->expiry_date?->format('Y-m-d') ?? 'no-expiry')
            ->map(function ($stocks) {
                $first = $stocks->first();
                return (object) [
                    'expiry_date' => $first->expiry_date,
                    'total_qty' => $stocks->sum('total_qty'),
                    'out_qty' => $stocks->sum('out_qty'),
                    'available' => $stocks->sum('available'),
                ];
            })
            ->values();

        $combinedSupplierPriceStats = $barang->stockMasuks()
            ->selectRaw('COUNT(*) as count, MIN(price_per_unit) as min_price, MAX(price_per_unit) as max_price, AVG(price_per_unit) as avg_price')
            ->whereNotNull('supplier_id')
            ->tap($stockInDateRangeFilter)
            ->first();

        $supplierStats = $barang->stockMasuks()
            ->selectRaw('supplier_id, COUNT(*) as count, MIN(price_per_unit) as min_price, MAX(price_per_unit) as max_price, AVG(price_per_unit) as avg_price')
            ->where('barang_id', $barang->id)
            ->whereNotNull('supplier_id')
            ->tap($stockInDateRangeFilter)
            ->with('supplier')
            ->groupBy('supplier_id')
            ->get();

        $stockIn = $stockInQuery->latest()->get();
        $stockOut = $stockOutQuery->latest()->get();

        return view('inventory.barang.show', compact('barang', 'detailStockMasuk', 'detailStockKeluar', 'detailCurrentStock', 'stockByExpiry', 'combinedSupplierPriceStats', 'supplierStats', 'stockIn', 'stockOut', 'fromDate', 'toDate'));
    }

    public function edit(Barang $barang)
    {
        return view('inventory.barang.edit', compact('barang'));
    }


    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:20',
            'department' => 'nullable|string|max:50',
            'new_department' => 'nullable|string|max:50',
        ]);

        $barang->update([
            'name' => $request->name,
            'unit' => $request->unit,
            'department' => $request->filled('new_department') ? $request->new_department : $request->department,
        ]);

        return redirect()->route('inventory.barang.index')->with('success', 'Barang berhasil diupdate.');
    }




    public function destroy(Barang $barang)
    {
        $current_stock = $barang->current_stock;
        if ($current_stock != 0) {
            return back()->with('error', 'Stok harus 0 untuk hapus. Saat ini: ' . $current_stock);
        }

        // Hapus related records if empty
        $barang->stockMasuks()->delete();
        $barang->stockKeluars()->delete();

        $barang->delete();
        return redirect()->route('inventory.barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function batches(Barang $barang)
    {
        $batches = StockMasuk::where('barang_id', $barang->id)
            ->where('quantity', '>', 0)
            ->where(function ($q) {
                $q->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>=', now()->toDateString());
            })
            ->orderByRaw('expiry_date IS NULL, expiry_date ASC')
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get()
            ->map(function ($sm) {
                $usedFromThisBatch = StockKeluar::where('stock_masuk_id', $sm->id)
                    ->where('status', 'approved')
                    ->sum('quantity_out');
                $available = $sm->quantity - $usedFromThisBatch;

                $expiry = $sm->expiry_date
                    ? Carbon::parse($sm->expiry_date)
                    : null;

                return [
                    'id'           => $sm->id,
                    'expiry_date'  => $expiry?->format('Y-m-d') ?? null,
                    'expiry_label' => $expiry?->format('d/m/Y') ?? 'Tanpa Expired',
                    'quantity'     => $sm->quantity,
                    'available'    => $available,
                ];
            })
            ->filter(fn($b) => $b['available'] > 0)
            ->values();

        $unassignedUsed = StockKeluar::where('barang_id', $barang->id)
            ->whereNull('stock_masuk_id')
            ->where('status', 'approved')
            ->sum('quantity_out');

        if ($unassignedUsed > 0) {
            $batches = $batches
                ->map(function ($batch) use (&$unassignedUsed) {
                    if ($unassignedUsed <= 0) {
                        return $batch;
                    }

                    $deducted = min($batch['available'], $unassignedUsed);
                    $batch['available'] -= $deducted;
                    $unassignedUsed -= $deducted;

                    return $batch;
                })
                ->filter(fn($batch) => $batch['available'] > 0)
                ->values();
        }

        return response()->json([
            'current_stock' => $barang->current_stock,
            'department'    => $barang->department,
            'batches'       => $batches,
        ]);
    }
}

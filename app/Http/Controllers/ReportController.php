<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\StockMasuk;
use App\Models\StockKeluar;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function barang(Request $request)
    {
        $barangs = Barang::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_barang')
            ->orderBy('name')
            ->paginate(15);

        $barangRows = $barangs->getCollection()
            ->flatMap(fn ($barang) => $this->barangExpiryRows($barang));

        return view('inventory.reports.barang', compact('barangs', 'barangRows'));
    }

    public function exportBarang(Request $request)
    {
        $search = $request->filled('search') ? $request->search : null;

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\BarangExport($search),
            'laporan-barang' . ($search ? '-' . str($search)->slug() : '') . '.xlsx'
        );
    }

    private function barangExpiryRows(Barang $barang)
    {
        $batches = StockMasuk::where('barang_id', $barang->id)
            ->where('quantity', '>', 0)
            ->orderByRaw('expiry_date IS NULL, expiry_date ASC')
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get()
            ->map(function ($stockMasuk) {
                $usedFromThisBatch = StockKeluar::where('stock_masuk_id', $stockMasuk->id)
                    ->where('status', 'approved')
                    ->sum('quantity_out');

                return (object) [
                    'expiry_date' => $stockMasuk->expiry_date,
                    'available' => $stockMasuk->quantity - $usedFromThisBatch,
                ];
            })
            ->filter(fn ($batch) => $batch->available > 0)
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

                    $deducted = min($batch->available, $unassignedUsed);
                    $batch->available -= $deducted;
                    $unassignedUsed -= $deducted;

                    return $batch;
                })
                ->filter(fn ($batch) => $batch->available > 0)
                ->values();
        }

        $rows = $batches
            ->groupBy(fn ($batch) => $batch->expiry_date?->format('Y-m-d') ?? 'no-expiry')
            ->map(function ($batches) use ($barang) {
                $first = $batches->first();

                return (object) [
                    'barang' => $barang,
                    'qty' => $batches->sum('available'),
                    'expiry_date' => $first->expiry_date,
                ];
            })
            ->values();

        if ($rows->isEmpty()) {
            return collect([
                (object) [
                    'barang' => $barang,
                    'qty' => $barang->current_stock,
                    'expiry_date' => null,
                ],
            ]);
        }

        return $rows;
    }

    public function daily(Request $request)
    {
        $date = $request->date ?? Carbon::today()->toDateString();
        $masuks = StockMasuk::whereDate('entry_date', $date)->with('barang', 'user')->get();
        $keluars = StockKeluar::whereDate('out_date', $date)->with('barang', 'user')->get();
        return view('inventory.reports.daily', compact('date', 'masuks', 'keluars'));
    }


    public function monthly(Request $request)
    {
        $year = $request->get('year', Carbon::now()->year);
        $month = $request->get('month', Carbon::now()->month);
        $search = $request->get('search');
        $department = $request->get('department');

        $start = Carbon::create($year, $month, 1)->startOfMonth();

        $barangIds = collect()
            ->merge(StockMasuk::whereYear('entry_date', $year)
                ->whereMonth('entry_date', $month)
                ->pluck('barang_id'))
            ->merge(StockKeluar::whereYear('out_date', $year)
                ->whereMonth('out_date', $month)
                ->pluck('barang_id'))
            ->unique()
            ->values();

        $barangs = Barang::whereIn('id', $barangIds)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            })
            ->when($department, fn ($query, $department) => $query->where('department', $department))
            ->orderBy('name')
            ->get();

        $masukByBarang = StockMasuk::whereIn('barang_id', $barangs->pluck('id'))
            ->whereYear('entry_date', $year)
            ->whereMonth('entry_date', $month)
            ->selectRaw('barang_id, SUM(quantity) as masuk_qty, SUM(total_price) as nilai_masuk')
            ->groupBy('barang_id')
            ->get()
            ->keyBy('barang_id');

        $keluarByBarang = StockKeluar::whereIn('barang_id', $barangs->pluck('id'))
            ->whereYear('out_date', $year)
            ->whereMonth('out_date', $month)
            ->where('status', 'approved')
            ->selectRaw('barang_id, SUM(quantity_out) as keluar_qty')
            ->groupBy('barang_id')
            ->get()
            ->keyBy('barang_id');

        $dailyData = $barangs->map(function ($barang) use ($masukByBarang, $keluarByBarang) {
            $masuk = $masukByBarang->get($barang->id);
            $keluar = $keluarByBarang->get($barang->id);

            return (object) [
                'barang_name' => $barang->name,
                'kode_barang' => $barang->kode_barang,
                'department' => $barang->department,
                'masuk_qty' => (int) ($masuk->masuk_qty ?? 0),
                'keluar_qty' => (int) ($keluar->keluar_qty ?? 0),
                'saldo' => (int) ($masuk->masuk_qty ?? 0) - (int) ($keluar->keluar_qty ?? 0),
                'nilai_masuk' => (float) ($masuk->nilai_masuk ?? 0),
            ];
        });

        $departments = Barang::whereNotNull('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('inventory.reports.monthly', compact('dailyData', 'year', 'month', 'search', 'department', 'departments'));
    }


    public function supplier()
    {
        $supplierReports = DB::table('stock_masuks')
            ->leftJoin('suppliers', 'stock_masuks.supplier_id', '=', 'suppliers.id')
            ->selectRaw('COALESCE(suppliers.name, "Tanpa Supplier") as supplier_name, SUM(total_price) as total_price, COUNT(*) as transaksi_count')
            ->groupBy('supplier_name')
            ->orderByDesc('total_price')
            ->get();

        $totalAll = $supplierReports->sum('total_price');

        return view('inventory.reports.supplier', compact('supplierReports', 'totalAll'));
    }


}


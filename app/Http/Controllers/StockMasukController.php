<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMasuk;
use App\Models\Barang;
use App\Models\Supplier;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class StockMasukController extends Controller
{

public function index(Request $request)
    {
        $query = StockMasuk::with(['barang.supplier', 'supplier', 'user', 'approvedBy']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('barang', function ($barangQuery) use ($search) {
                $barangQuery->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('entry_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('entry_date', '<=', $request->to_date);
        }

        $stockMasuks = $query->latest()->paginate(20);

        return view('inventory.stock-masuks.index', compact('stockMasuks'));
    }



    public function create(Request $request)
    {
        $barang = null;
        $quickMode = false;

        if ($request->filled('barang_id')) {
            $barang = Barang::with('supplier')->findOrFail($request->barang_id);
            $quickMode = true;
        }


        $barangs = Barang::all();
        $suppliers = Supplier::all();
        return view('inventory.stock-masuks.create', compact('barangs', 'suppliers', 'barang', 'quickMode'));

    }




    public function store(Request $request)
    {
        $request->merge([
            'entry_date' => $request->input('entry_date') ?: today()->format('Y-m-d'),
        ]);

        $request->validate([
            'existing_barang_id' => 'nullable|exists:barangs,id',
            'barang_name' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:20',
            'quantity' => 'required|integer|min:1',
            'price_per_unit' => 'required|numeric|min:0',
            'entry_date' => 'required|date',
            'expiry_date' => 'nullable|date|after_or_equal:entry_date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'supplier_name' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:50',
            'new_department' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            if (!$request->filled('existing_barang_id') && !$request->filled('barang_name')) {
                abort(422, 'Barang harus dipilih atau nama barang harus diisi.');
            }
            
            if (!$request->filled('existing_barang_id') && !$request->unit) {
                abort(422, 'Unit harus diisi untuk barang baru.');
            }
            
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

            $barang = null;
            $department = $request->filled('new_department') ? $request->new_department : $request->department;

            if ($request->filled('existing_barang_id')) {
                $barang = Barang::find($request->existing_barang_id);
                $department = $barang->department;
                $unit = $barang->unit;
            } else {
                $barang = Barang::firstOrCreate(
                    ['name' => trim($request->barang_name)],
                    [
                        'unit' => $request->unit,
                        'supplier_id' => $supplier_id,
                    ]
                );
                $unit = $request->unit;
                if ($department) {
                    $barang->update(['department' => $department]);
                }
            }

            $stockMasuk = StockMasuk::create([
                'barang_id' => $barang->id,
                'quantity' => $request->quantity,
                'price_per_unit' => $request->price_per_unit,
                'total_price' => $request->quantity * $request->price_per_unit,
                'entry_date' => $request->entry_date,
                'expiry_date' => $request->expiry_date,
                'supplier_id' => $supplier_id,
                'notes' => $request->notes,
                'user_id' => auth()->id(),
                'department' => $department,
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });

        $action = $request->input('action', 'save');
        if ($action === 'save_new') {
            return redirect()->route('inventory.stock-masuks.create')->with('success', 'Stock masuk berhasil ditambahkan. Lanjut?');
        }

        return redirect()->route('inventory.stock-masuks.index')->with('success', 'Stock masuk ditambahkan.');
    }

    public function edit(StockMasuk $stockMasuk)
    {
        return view('inventory.stock-masuks.edit', compact('stockMasuk'));
    }

    public function update(Request $request, StockMasuk $stockMasuk)
    {
        $request->validate([
            'status' => 'sometimes|in:approved,rejected',
            'quantity' => 'sometimes|integer|min:1',
            'price_per_unit' => 'sometimes|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $editData = [];

        if ($request->has('quantity')) {
            $editData['quantity'] = $request->quantity;
        }
        if ($request->has('price_per_unit')) {
            $editData['price_per_unit'] = $request->price_per_unit;
        }
        if ($request->has('quantity') || $request->has('price_per_unit')) {
            $quantity = $editData['quantity'] ?? $stockMasuk->quantity;
            $pricePerUnit = $editData['price_per_unit'] ?? $stockMasuk->price_per_unit;
            $editData['total_price'] = $quantity * $pricePerUnit;
        }
        if ($request->has('expiry_date')) {
            $editData['expiry_date'] = $request->expiry_date;
        }
        if ($request->has('notes')) {
            $editData['notes'] = $request->notes;
        }

        if ($request->has('status')) {
            $user = auth()->user();

            if (!$user->canApproveStock()) {
                abort(403);
            }

            if (!$user->canApproveStockRecord($stockMasuk)) {
                return back()->with('error', 'Anda hanya memiliki hak approval 1x untuk data yang sama.');
            }

            $pendingChanges = $stockMasuk->pending_changes ?? [];
            $originalStatus = $pendingChanges['_original_status'] ?? $stockMasuk->status;
            $pendingData = collect($pendingChanges)
                ->except('_original_status', '_edited_by', '_requires_repeat_approval')
                ->all();

            if ($request->status === 'approved') {
                $data = array_merge($editData, $pendingData, [
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'approval_action' => 'approved',
                    'pending_changes' => null,
                ]);

                $stockMasuk->update($data);

                return back()->with('success', 'Data berhasil disetujui dan perubahan sudah diterapkan.');
            }

            $stockMasuk->update([
                'status' => $stockMasuk->pending_changes ? $originalStatus : 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'approval_action' => 'rejected',
                'pending_changes' => null,
            ]);

            return back()->with('success', 'Perubahan berhasil ditolak.');
        }

        if (!auth()->user()->canApproveStockRepeat()) {
            $editData['_original_status'] = $stockMasuk->pending_changes['_original_status'] ?? $stockMasuk->status;
            $editData['_edited_by'] = auth()->id();
            $editData['_requires_repeat_approval'] = auth()->user()->canApproveStock();

            $stockMasuk->update([
                'pending_changes' => $editData,
                'approval_action' => null,
                'approved_by' => null,
                'approved_at' => null,
            ]);

            return redirect()->route('inventory.stock-masuks.index')
                ->with('success', 'Perubahan berhasil disimpan dan menunggu approval.');
        }

        $stockMasuk->update($editData);

        return redirect()->route('inventory.stock-masuks.index')
            ->with('success', 'Data berhasil diupdate.');
    }


    public function export(Request $request)
    {
        $fromDate = $request->filled('from_date') ? Carbon::parse($request->from_date) : null;
        $toDate = $request->filled('to_date') ? Carbon::parse($request->to_date) : null;
        $search = $request->filled('search') ? $request->search : null;

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\StockMasukExport($fromDate, $toDate, $search),
            'riwayat-masuk' . ($fromDate ? '-' . $fromDate->format('Ymd') : '') . ($toDate ? '-' . $toDate->format('Ymd') : '') . '.xlsx'
        );
    }
}






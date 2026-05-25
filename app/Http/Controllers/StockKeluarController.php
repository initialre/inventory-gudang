<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockKeluar;
use App\Models\StockMasuk;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = StockKeluar::with(['barang', 'user', 'approvedBy']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('purpose', 'like', '%' . $search . '%')
                    ->orWhere('notes', 'like', '%' . $search . '%')
                    ->orWhereHas('barang', function ($barangQuery) use ($search) {
                        $barangQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('out_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('out_date', '<=', $request->to_date);
        }

        $stockKeluars = $query->latest()->paginate(20);

        return view('inventory.stock-keluars.index', compact('stockKeluars'));
    }

    public function create(Request $request)
    {
        $barang = null;
        $quickMode = false;
        $expiryBatches = [];

        if ($request->filled('barang_id')) {
            $barang = Barang::with(['supplier', 'stockMasuks' => function ($q) {
                $q->latest('entry_date')->limit(1);
            }])->findOrFail($request->barang_id);
            $quickMode = true;
        }

        $barangs = Barang::whereHas('stockMasuks', function ($query) {
            $query->whereRaw("quantity - COALESCE((SELECT SUM(quantity_out) FROM stock_keluars WHERE stock_masuk_id = stock_masuks.id AND status = 'approved' AND deleted_at IS NULL), 0) > 0");
        })->get();

        return view('inventory.stock-keluars.create', compact('barangs', 'barang', 'quickMode', 'expiryBatches'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->canInputStock()) {
            abort(403);
        }

        $request->validate([
            'existing_barang_id'   => 'nullable|exists:barangs,id',
            'barang_name'          => 'nullable|string|max:255',
            'batch_ids'            => 'nullable|array',
            'batch_ids.*'          => 'exists:stock_masuks,id',
            'batch_quantities'     => 'nullable|array',
            'batch_quantities.*'   => 'integer|min:1',
            'quantity_out'         => 'required|integer|min:1',
            'out_date'             => 'required|date',
            'purpose'              => 'required|string|max:100',
            'notes'                => 'nullable|string',
        ]);

        if ($request->filled('existing_barang_id')) {
            $barang = Barang::findOrFail($request->existing_barang_id);
            $department = $barang->department;
        } else {
            $barang = Barang::firstOrCreate(
                ['name' => trim($request->barang_name)],
                ['unit' => $request->unit ?? 'pcs']
            );
            $department = $request->department;
        }

        $batchIds = $request->input('batch_ids', []);
        $batchQuantities = $request->input('batch_quantities', []);

        $error = DB::transaction(function () use ($request, $barang, $department, $batchIds, $batchQuantities) {
            $availableBatches = $this->availableBatchesForBarang($barang->id, true);
            $stockTersedia = $availableBatches->sum('available');

            if ((int) $request->quantity_out > $stockTersedia) {
                return [
                    'quantity_out' => "Qty keluar ({$request->quantity_out}) melebihi stok tersedia ({$stockTersedia}).",
                ];
            }

            $lines = $this->buildStockOutLines(
                $availableBatches,
                (int) $request->quantity_out,
                $batchIds,
                $batchQuantities
            );

            if (isset($lines['error'])) {
                return $lines['error'];
            }

            foreach ($lines as $line) {
                StockKeluar::create([
                    'barang_id'      => $barang->id,
                    'quantity_out'   => $line['quantity'],
                    'out_date'       => $request->out_date,
                    'purpose'        => $request->purpose,
                    'user_id'        => auth()->id(),
                    'notes'          => $request->notes,
                    'status'         => 'approved',
                    'approved_by'    => auth()->id(),
                    'approved_at'    => now(),
                    'approval_action' => 'approved',
                    'department'     => $department,
                    'expiry_date'    => $line['batch']->expiry_date ? Carbon::parse($line['batch']->expiry_date)->format('Y-m-d') : null,
                    'stock_masuk_id' => $line['batch']->id,
                ]);
            }

            return null;
        });

        if ($error) {
            return back()->withErrors($error)->withInput();
        }

        $action = $request->input('action', 'save');
        if ($action === 'save_new') {
            return redirect()->route('inventory.stock-keluars.create')->with('success', 'Stock keluar berhasil dicatat dan stok barang sudah berkurang. Lanjut?');
        }

        return redirect()->route('inventory.stock-keluars.index')->with('success', 'Stock keluar dicatat dan stok barang sudah berkurang.');
    }

    public function edit(StockKeluar $stockKeluar)
    {
        $maxQuantityOut = $this->maxEditableQuantity($stockKeluar);

        return view('inventory.stock-keluars.edit', compact('stockKeluar', 'maxQuantityOut'));
    }

    public function update(Request $request, StockKeluar $stockKeluar)
    {
        $request->validate([
            'quantity_out' => 'sometimes|integer|min:1',
            'out_date'     => 'sometimes|date',
            'purpose'      => 'sometimes|string|max:100',
            'notes'        => 'nullable|string',
            'status'       => 'sometimes|in:pending,approved,rejected',
        ]);

        $editData = [];
        if ($request->has('quantity_out')) $editData['quantity_out'] = $request->quantity_out;
        if ($request->has('out_date'))     $editData['out_date']     = $request->out_date;
        if ($request->has('purpose'))      $editData['purpose']      = $request->purpose;
        if ($request->has('notes'))        $editData['notes']        = $request->notes;

        if ($request->has('status')) {
            $user = auth()->user();

            if (!$user->canApproveStock()) {
                abort(403);
            }

            if (!$user->canApproveStockRecord($stockKeluar)) {
                return back()->with('error', 'Anda hanya memiliki hak approval 1x untuk data yang sama.');
            }

            $newStatus = $request->status;
            $pendingChanges = $stockKeluar->pending_changes ?? [];
            $originalStatus = $pendingChanges['_original_status'] ?? $stockKeluar->status;
            $pendingData = collect($pendingChanges)
                ->except('_original_status', '_edited_by', '_requires_repeat_approval')
                ->all();

            if ($stockKeluar->status !== 'pending' && !$stockKeluar->pending_changes) {
                return back()->with('error', 'Hanya data berstatus pending yang dapat diubah.');
            }

            if ($newStatus === 'approved') {
                $quantityOut = $pendingData['quantity_out'] ?? $editData['quantity_out'] ?? $stockKeluar->quantity_out;
                $stockTersedia = $this->maxEditableQuantity($stockKeluar);

                if ($quantityOut > $stockTersedia) {
                    return back()->with('error',
                        "Tidak dapat disetujui: qty keluar ({$quantityOut}) melebihi stok tersedia ({$stockTersedia})."
                    );
                }

                $stockKeluar->update(array_merge($editData, $pendingData, [
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'approval_action' => 'approved',
                    'pending_changes' => null,
                ]));

                return back()->with('success', 'Data berhasil disetujui dan perubahan sudah diterapkan.');
            }

            $stockKeluar->update([
                'status' => $stockKeluar->pending_changes ? $originalStatus : 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'approval_action' => 'rejected',
                'pending_changes' => null,
            ]);

            return back()->with('success', 'Perubahan berhasil ditolak.');
        }

        if ($request->has('quantity_out')) {
            $stockTersedia = $this->maxEditableQuantity($stockKeluar);

            if ($request->quantity_out > $stockTersedia) {
                return back()->withErrors([
                    'quantity_out' => "Qty keluar ({$request->quantity_out}) melebihi stok tersedia ({$stockTersedia}).",
                ])->withInput();
            }
        }

        if (!auth()->user()->canApproveStockRepeat()) {
            $editData['_original_status'] = $stockKeluar->pending_changes['_original_status'] ?? $stockKeluar->status;
            $editData['_edited_by'] = auth()->id();
            $editData['_requires_repeat_approval'] = auth()->user()->canApproveStock();

            $stockKeluar->update([
                'pending_changes' => $editData,
                'approval_action' => null,
                'approved_by' => null,
                'approved_at' => null,
            ]);

            return redirect()->route('inventory.stock-keluars.index')
                ->with('success', 'Perubahan berhasil disimpan dan menunggu approval.');
        }

        $stockKeluar->update($editData);

        return redirect()->route('inventory.stock-keluars.index')
            ->with('success', 'Data berhasil diupdate.');
    }

    private function maxEditableQuantity(StockKeluar $stockKeluar): int
    {
        if ($stockKeluar->stock_masuk_id) {
            $batch = StockMasuk::find($stockKeluar->stock_masuk_id);

            if (!$batch) {
                return 0;
            }

            $usedByOtherApprovedOut = StockKeluar::where('stock_masuk_id', $batch->id)
                ->where('status', 'approved')
                ->where('id', '!=', $stockKeluar->id)
                ->sum('quantity_out');

            return max(0, (int) $batch->quantity - (int) $usedByOtherApprovedOut);
        }

        return max(
            0,
            (int) $stockKeluar->barang->current_stock
                + ($stockKeluar->status === 'approved' ? (int) $stockKeluar->quantity_out : 0)
        );
    }

    public function export(Request $request)
    {
        $fromDate = $request->filled('from_date') ? Carbon::parse($request->from_date) : null;
        $toDate = $request->filled('to_date') ? Carbon::parse($request->to_date) : null;
        $search = $request->filled('search') ? $request->search : null;

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\StockKeluarExport($fromDate, $toDate, $search),
            'riwayat-keluar' . ($fromDate ? '-' . $fromDate->format('Ymd') : '') . ($toDate ? '-' . $toDate->format('Ymd') : '') . '.xlsx'
        );
    }

    private function availableBatchesForBarang(int $barangId, bool $lock = false)
    {
        $query = StockMasuk::where('barang_id', $barangId)
            ->where('quantity', '>', 0)
            ->where(function ($q) {
                $q->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>=', now()->toDateString());
            })
            ->orderByRaw('expiry_date IS NULL, expiry_date ASC')
            ->orderBy('entry_date')
            ->orderBy('id');

        if ($lock) {
            $query->lockForUpdate();
        }

        $batches = $query->get()
            ->map(function ($batch) {
                $used = StockKeluar::where('stock_masuk_id', $batch->id)
                    ->where('status', 'approved')
                    ->sum('quantity_out');

                $batch->available = max(0, $batch->quantity - $used);

                return $batch;
            })
            ->filter(fn ($batch) => $batch->available > 0)
            ->values();

        $unassignedUsed = StockKeluar::where('barang_id', $barangId)
            ->whereNull('stock_masuk_id')
            ->where('status', 'approved')
            ->sum('quantity_out');

        if ($unassignedUsed <= 0) {
            return $batches;
        }

        return $batches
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

    private function buildStockOutLines($availableBatches, int $quantityOut, array $batchIds, array $batchQuantities): array
    {
        $selectedLines = [];

        foreach ($batchIds as $idx => $batchId) {
            $qty = (int) ($batchQuantities[$idx] ?? 0);
            if ($qty <= 0) {
                continue;
            }

            $batch = $availableBatches->firstWhere('id', (int) $batchId);
            if (!$batch) {
                return ['error' => ['batch_ids' => 'Batch yang dipilih tidak valid atau stoknya sudah habis.']];
            }

            if ($qty > $batch->available) {
                $label = $batch->expiry_date
                    ? Carbon::parse($batch->expiry_date)->format('d/m/Y')
                    : 'tanpa expired';

                return ['error' => [
                    'batch_ids' => "Qty ({$qty}) untuk batch exp. {$label} melebihi stok tersedia ({$batch->available}).",
                ]];
            }

            $selectedLines[] = [
                'batch' => $batch,
                'quantity' => $qty,
            ];
        }

        if (!empty($selectedLines)) {
            $selectedTotal = collect($selectedLines)->sum('quantity');

            if ($selectedTotal !== $quantityOut) {
                return ['error' => [
                    'quantity_out' => "Total qty per batch ({$selectedTotal}) harus sama dengan qty keluar ({$quantityOut}).",
                ]];
            }

            return $selectedLines;
        }

        $remaining = $quantityOut;
        $lines = [];

        foreach ($availableBatches as $batch) {
            if ($remaining <= 0) {
                break;
            }

            $qty = min($remaining, $batch->available);
            $lines[] = [
                'batch' => $batch,
                'quantity' => $qty,
            ];
            $remaining -= $qty;
        }

        if ($remaining > 0) {
            $available = $quantityOut - $remaining;

            return ['error' => [
                'quantity_out' => "Qty keluar ({$quantityOut}) melebihi stok tersedia ({$available}).",
            ]];
        }

        return $lines;
    }
}

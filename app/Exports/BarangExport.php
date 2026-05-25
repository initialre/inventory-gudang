<?php

namespace App\Exports;

use App\Models\Barang;
use App\Models\StockMasuk;
use App\Models\StockKeluar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class BarangExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        return Barang::query()
            ->when($this->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_barang')
            ->orderBy('name')
            ->get()
            ->flatMap(fn ($barang) => $this->barangExpiryRows($barang))
            ->map(function ($row) {
                return [
                    $row->barang->kode_barang ?? '-',
                    $row->barang->name,
                    $row->qty,
                    $row->barang->unit,
                    $row->expiry_date?->format('d/m/Y') ?? '-',
                ];
            });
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

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Barang',
            'Qty',
            'Unit Satuan',
            'Expired',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '34C759']
            ]],
        ];
    }

    public function title(): string
    {
        return 'Daftar Barang';
    }
}


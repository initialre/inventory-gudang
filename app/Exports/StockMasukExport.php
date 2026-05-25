<?php

namespace App\Exports;

use App\Models\StockMasuk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class StockMasukExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $fromDate;
    protected $toDate;
    protected $search;

    public function __construct($fromDate = null, $toDate = null, $search = null)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->search = $search;
    }

    public function collection()
    {
        $query = StockMasuk::with(['barang', 'supplier', 'user']);

        if ($this->search) {
            $search = $this->search;
            $query->whereHas('barang', function ($barangQuery) use ($search) {
                $barangQuery->where('name', 'like', '%' . $search . '%');
            });
        }
        
        if ($this->fromDate) {
            $query->whereDate('entry_date', '>=', $this->fromDate);
        }

        if ($this->toDate) {
            $query->whereDate('entry_date', '<=', $this->toDate);
        }
        
        return $query->get()->map(function ($stock) {
            return [
                $stock->entry_date->format('d/m/Y'),
                $stock->barang->name,
                $stock->quantity,
                $stock->barang->unit,
                number_format($stock->price_per_unit, 0, ',', '.'),
                number_format($stock->total_price, 0, ',', '.'),
                $stock->expiry_date ? $stock->expiry_date->format('d/m/Y') : '-',
                $stock->supplier?->name ?? $stock->barang->supplier?->name ?? '-',
                $stock->department ?? '-',
                $stock->notes ?? '-',
                $stock->user->name,
                $stock->status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Barang',
            'Qty',
            'Unit',
            'Harga/Unit',
            'Total',
            'Expired',
            'Supplier',
            'Departemen',
            'Catatan',
            'User',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ]],
        ];
    }

    public function title(): string
    {
        return 'Report Masuk ' . ($this->fromDate && $this->toDate 
            ? Carbon::parse($this->fromDate)->format('d-m-Y') . ' s/d ' . Carbon::parse($this->toDate)->format('d-m-Y')
            : ($this->fromDate ? Carbon::parse($this->fromDate)->format('d-m-Y') : 'Semua'));
    }
}

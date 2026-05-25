<?php

namespace App\Exports;

use App\Models\StockKeluar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class StockKeluarExport implements FromCollection, WithHeadings, WithStyles, WithTitle, ShouldAutoSize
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
        $query = StockKeluar::with(['barang', 'user']);

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('purpose', 'like', '%' . $search . '%')
                    ->orWhere('notes', 'like', '%' . $search . '%')
                    ->orWhereHas('barang', function ($barangQuery) use ($search) {
                        $barangQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($this->fromDate) {
            $query->whereDate('out_date', '>=', $this->fromDate);
        }
        if ($this->toDate) {
            $query->whereDate('out_date', '<=', $this->toDate);
        }

        return $query->get()->map(function ($stock) {
            return [
                $stock->out_date->format('d/m/Y'),
                $stock->barang->name,
                $stock->quantity_out,
                $stock->barang->unit,
                $stock->expiry_date?->format('d/m/Y') ?? '-',
                $stock->department ?? '-',
                $stock->notes ?? '-',
                $stock->user->name,
                $stock->status_label,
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
            'Expired',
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
                'startColor' => ['rgb' => 'FF6B6B']
            ]],
        ];
    }

    public function title(): string
    {
        return 'Report Keluar';
    }
}

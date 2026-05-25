<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\Barang;
use App\Models\StockMasuk;
use App\Models\StockKeluar;
use App\Models\User;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $staff = User::where('role', 'staff_gudang')->first()
            ?? User::where('role', 'super_user')->first()
            ?? User::first();

        $approver = User::where('role', 'admin')->first()
            ?? User::where('role', 'super_user')->first()
            ?? $staff;

        $supplierKitchen = Supplier::updateOrCreate(
            ['name' => 'Supplier ABC'],
            [
                'contact' => '08123456789',
                'address' => 'Jl. ABC No.1',
            ]
        );

        $supplierBar = Supplier::updateOrCreate(
            ['name' => 'Supplier XYZ'],
            [
                'contact' => '08987654321',
                'address' => 'Jl. XYZ No.2',
            ]
        );

        $supplierService = Supplier::updateOrCreate(
            ['name' => 'Supplier Fresh Mart'],
            [
                'contact' => '087700001111',
                'address' => 'Jl. Pasar No.8',
            ]
        );

        $beras = $this->seedBarang(
            'Beras 5kg',
            'kg',
            'Kitchen',
            $supplierKitchen->id
        );

        $minyak = $this->seedBarang(
            'Minyak Goreng 1L',
            'liter',
            'Kitchen',
            $supplierKitchen->id
        );

        $sirup = $this->seedBarang(
            'Sirup Lemon',
            'botol',
            'Bar',
            $supplierBar->id
        );

        $tissue = $this->seedBarang(
            'Tissue Meja',
            'pack',
            'Service',
            $supplierService->id
        );

        $berasBatch = $this->seedStockMasuk($beras, 100, 15000, '2026-05-01', null, $supplierKitchen->id, $staff->id, $approver?->id, 'Stok awal tanpa expired');
        $minyakBatch = $this->seedStockMasuk($minyak, 60, 18000, '2026-05-03', '2026-12-31', $supplierKitchen->id, $staff->id, $approver?->id, 'Stok awal satu expired');
        $sirupBatch1 = $this->seedStockMasuk($sirup, 30, 22000, '2026-05-05', '2026-09-30', $supplierBar->id, $staff->id, $approver?->id, 'Batch expired pertama');
        $sirupBatch2 = $this->seedStockMasuk($sirup, 45, 23000, '2026-05-10', '2027-01-31', $supplierBar->id, $staff->id, $approver?->id, 'Batch expired kedua');
        $tissueBatch = $this->seedStockMasuk($tissue, 80, 6500, '2026-05-07', null, $supplierService->id, $staff->id, $approver?->id, 'Stok service tanpa expired');

        $this->seedStockKeluar($berasBatch, 12, '2026-05-12', 'Kitchen', $staff->id, $approver?->id, 'Pemakaian dapur');
        $this->seedStockKeluar($minyakBatch, 8, '2026-05-13', 'Kitchen', $staff->id, $approver?->id, 'Pemakaian dapur');
        $this->seedStockKeluar($sirupBatch1, 10, '2026-05-14', 'Bar', $staff->id, $approver?->id, 'Pemakaian bar batch 1');
        $this->seedStockKeluar($sirupBatch2, 5, '2026-05-15', 'Bar', $staff->id, $approver?->id, 'Pemakaian bar batch 2');
        $this->seedStockKeluar($tissueBatch, 15, '2026-05-16', 'Service', $staff->id, $approver?->id, 'Pemakaian service');
    }

    private function seedBarang(string $name, string $unit, string $department, int $supplierId): Barang
    {
        return Barang::updateOrCreate(
            ['name' => $name],
            [
                'barcode' => null,
                'unit' => $unit,
                'department' => $department,
                'supplier_id' => $supplierId,
            ]
        );
    }

    private function seedStockMasuk(
        Barang $barang,
        int $quantity,
        int $pricePerUnit,
        string $entryDate,
        ?string $expiryDate,
        int $supplierId,
        int $userId,
        ?int $approvedBy,
        string $notes
    ): StockMasuk {
        return StockMasuk::updateOrCreate(
            [
                'barang_id' => $barang->id,
                'entry_date' => $entryDate,
                'expiry_date' => $expiryDate,
                'notes' => $notes,
            ],
            [
                'quantity' => $quantity,
                'price_per_unit' => $pricePerUnit,
                'total_price' => $quantity * $pricePerUnit,
                'supplier_id' => $supplierId,
                'user_id' => $userId,
                'department' => $barang->department,
                'status' => 'approved',
                'approved_by' => $approvedBy,
                'approved_at' => now(),
            ]
        );
    }

    private function seedStockKeluar(
        StockMasuk $stockMasuk,
        int $quantity,
        string $outDate,
        string $purpose,
        int $userId,
        ?int $approvedBy,
        string $notes
    ): void {
        StockKeluar::updateOrCreate(
            [
                'stock_masuk_id' => $stockMasuk->id,
                'out_date' => $outDate,
                'notes' => $notes,
            ],
            [
                'barang_id' => $stockMasuk->barang_id,
                'quantity_out' => $quantity,
                'purpose' => $purpose,
                'user_id' => $userId,
                'status' => 'approved',
                'approved_by' => $approvedBy,
                'approved_at' => now(),
                'expiry_date' => $stockMasuk->expiry_date,
                'department' => $stockMasuk->department,
            ]
        );
    }
}

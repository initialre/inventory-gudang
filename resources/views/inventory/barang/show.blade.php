@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Detail Barang</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <h2 class="text-lg font-semibold mb-3">Informasi Barang</h2>
                        <div class="space-y-2">
                            <p><span class="font-medium">Kode Barang:</span> {{ $barang->kode_barang ?? '-' }}</p>
                            <p><span class="font-medium">Nama Barang:</span> {{ $barang->name }}</p>
                            <p><span class="font-medium">Departemen:</span> {{ $barang->department ?? '-' }}</p>
                            <p><span class="font-medium">Unit:</span> {{ $barang->unit }}</p>
                            <p><span class="font-medium">Supplier:</span> {{ $barang->supplier?->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold mb-3">Status Stok</h2>
                        <div class="space-y-2">
                            <p>
                                <span class="font-medium">{{ $fromDate || $toDate ? 'Stock Pada Range:' : 'Stock Saat Ini:' }}</span>
                                <span class="font-bold">{{ number_format($detailCurrentStock) }} {{ $barang->unit }}</span>
                            </p>
                            <p><span class="font-medium">Total Stock Masuk:</span> {{ number_format($detailStockMasuk) }} {{ $barang->unit }}</p>
                            <p><span class="font-medium">Total Stock Keluar:</span> {{ number_format($detailStockKeluar) }} {{ $barang->unit }}</p>
                            <p><span class="font-medium">Expired Terdekat:</span> 
                                @if($barang->nearest_expired)
                                    {{ $barang->nearest_expired->format('d/m/Y') }}
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Stock Berdasarkan Expired</h2>
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border p-2 text-left">Tanggal Expired</th>
                                <th class="border p-2 text-right">Stock Masuk</th>
                                <th class="border p-2 text-right">Stock Keluar</th>
                                <th class="border p-2 text-right">Tersedia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockByExpiry as $stock)
                                <tr>
                                    <td class="border p-2">{{ $stock->expiry_date ? \Carbon\Carbon::parse($stock->expiry_date)->format('d/m/Y') : 'Tidak ada' }}</td>
                                    <td class="border p-2 text-right">{{ number_format($stock->total_qty) }}</td>
                                    <td class="border p-2 text-right">{{ number_format($stock->out_qty) }}</td>
                                    <td class="border p-2 text-right">{{ number_format($stock->available) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="border p-2 text-center">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Filter Tanggal</h2>
                    <form method="GET" class="flex flex-wrap gap-2 items-center">
                        <input type="date" name="from_date" value="{{ $fromDate }}" class="border rounded px-2 py-1">
                        <input type="date" name="to_date" value="{{ $toDate }}" class="border rounded px-2 py-1">
                        <button type="submit" class="bg-gray-500 text-white px-3 py-1 rounded">Filter</button>
                        @if($fromDate || $toDate)
                            <a href="{{ route('inventory.barang.show', $barang) }}" class="bg-red-500 text-white px-3 py-1 rounded">Clear</a>
                        @endif
                    </form>
                </div>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Ringkasan Harga Semua Supplier</h2>
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border p-2 text-right">Jumlah Transaksi</th>
                                <th class="border p-2 text-right">Harga Terendah</th>
                                <th class="border p-2 text-right">Harga Tertinggi</th>
                                <th class="border p-2 text-right">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($combinedSupplierPriceStats && $combinedSupplierPriceStats->count > 0)
                                <tr>
                                    <td class="border p-2 text-right">{{ $combinedSupplierPriceStats->count }}</td>
                                    <td class="border p-2 text-right">Rp {{ number_format($combinedSupplierPriceStats->min_price, 0, ',', '.') }}</td>
                                    <td class="border p-2 text-right">Rp {{ number_format($combinedSupplierPriceStats->max_price, 0, ',', '.') }}</td>
                                    <td class="border p-2 text-right">Rp {{ number_format($combinedSupplierPriceStats->avg_price, 0, ',', '.') }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="4" class="border p-2 text-center">Tidak ada data</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if($supplierStats->isNotEmpty())
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Data Supplier</h2>
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border p-2 text-left">Supplier</th>
                                <th class="border p-2 text-right">Jumlah Transaksi</th>
                                <th class="border p-2 text-right">Harga Terendah</th>
                                <th class="border p-2 text-right">Harga Tertinggi</th>
                                <th class="border p-2 text-right">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($supplierStats as $stat)
                                <tr>
                                    <td class="border p-2">{{ $stat->supplier?->name ?? 'Unknown' }}</td>
                                    <td class="border p-2 text-right">{{ $stat->count }}</td>
                                    <td class="border p-2 text-right">Rp {{ number_format($stat->min_price, 0, ',', '.') }}</td>
                                    <td class="border p-2 text-right">Rp {{ number_format($stat->max_price, 0, ',', '.') }}</td>
                                    <td class="border p-2 text-right">Rp {{ number_format($stat->avg_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Riwayat Stok</h2>

                    <div class="mb-4">
                        <h3 class="font-medium mb-2">Stock Masuk</h3>
                        <table class="w-full border-collapse border text-sm">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="border p-1">Tanggal</th>
                                    <th class="border p-1">Qty</th>
                                    <th class="border p-1">Harga/Unit</th>
                                    <th class="border p-1">Supplier</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stockIn as $masuk)
                                    <tr>
                                        <td class="border p-1">{{ $masuk->entry_date->format('d/m/Y') }}</td>
                                        <td class="border p-1 text-right">{{ number_format($masuk->quantity) }}</td>
                                        <td class="border p-1 text-right">Rp {{ number_format($masuk->price_per_unit, 0, ',', '.') }}</td>
                                        <td class="border p-1">{{ $masuk->supplier?->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="border p-2 text-center">Tidak ada data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div>
                        <h3 class="font-medium mb-2">Stock Keluar</h3>
                        <table class="w-full border-collapse border text-sm">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="border p-1">Tanggal</th>
                                    <th class="border p-1">Qty</th>
                                    <th class="border p-1">Tujuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stockOut as $keluar)
                                    <tr>
                                        <td class="border p-1">{{ $keluar->out_date->format('d/m/Y') }}</td>
                                        <td class="border p-1 text-right">{{ number_format($keluar->quantity_out) }}</td>
                                        <td class="border p-1">{{ $keluar->purpose ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="border p-2 text-center">Tidak ada data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('inventory.barang.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali</a>
                    <div class="space-x-2">
                        <a href="{{ route('inventory.barang.edit', $barang) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

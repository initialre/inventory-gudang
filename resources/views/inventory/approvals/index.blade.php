@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Approval Stock</h1>

                <div class="mb-8">
                    <h2 class="text-lg font-semibold mb-3">Stock Masuk Pending</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border">
                            <thead>
                                <tr>
                                    <th class="border p-3">Tanggal</th>
                                    <th class="border p-3">Barang</th>
                                    <th class="border p-3">Qty</th>
                                    <th class="border p-3">Harga/Unit</th>
                                    <th class="border p-3">Supplier</th>
                                    <th class="border p-3">User</th>
                                    <th class="border p-3">Perubahan</th>
                                    <th class="border p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stockMasuks as $stock)
                                    @php($pending = collect($stock->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval'))
                                    <tr>
                                        <td class="border p-3">{{ $stock->entry_date->format('d/m/Y') }}</td>
                                        <td class="border p-3">{{ $stock->barang->name }}</td>
                                        <td class="border p-3 text-right">{{ number_format($stock->quantity) }}</td>
                                        <td class="border p-3 text-right">Rp {{ number_format($stock->price_per_unit, 0, ',', '.') }}</td>
                                        <td class="border p-3">{{ $stock->supplier?->name ?? $stock->barang->supplier?->name ?? '-' }}</td>
                                        <td class="border p-3">{{ $stock->user->name }}</td>
                                        <td class="border p-3">
                                            @if($pending->isNotEmpty())
                                                @include('inventory.partials.pending-changes', [
                                                    'model' => $stock,
                                                    'pending' => $pending,
                                                    'fields' => [
                                                        'quantity' => ['label' => 'Qty', 'type' => 'number'],
                                                        'price_per_unit' => ['label' => 'Harga/Unit', 'type' => 'currency'],
                                                        'total_price' => ['label' => 'Total', 'type' => 'currency'],
                                                        'expiry_date' => ['label' => 'Expired', 'type' => 'date'],
                                                        'notes' => ['label' => 'Catatan'],
                                                    ],
                                                ])
                                            @else
                                                <span class="text-orange-600 font-semibold">Data baru menunggu approval</span>
                                            @endif
                                        </td>
                                        <td class="border p-3 space-x-1 whitespace-nowrap">
                                            @if(auth()->user()->canApproveStockRecord($stock))
                                                <form method="POST" action="{{ route('inventory.stock-masuks.update', $stock) }}" class="inline">
                                                    @csrf @method('PUT')
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600" onclick="return confirm('Setujui stock masuk ini?')">Approve</button>
                                                </form>
                                                <form method="POST" action="{{ route('inventory.stock-masuks.update', $stock) }}" class="inline">
                                                    @csrf @method('PUT')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600" onclick="return confirm('Tolak stock masuk ini?')">Reject</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-500">Tidak dapat approval</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="border p-3 text-center text-gray-500">Tidak ada stock masuk yang menunggu approval.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $stockMasuks->withQueryString()->links() }}
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-semibold mb-3">Stock Keluar Pending</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border">
                            <thead>
                                <tr>
                                    <th class="border p-3">Tanggal</th>
                                    <th class="border p-3">Barang</th>
                                    <th class="border p-3">Qty</th>
                                    <th class="border p-3">Tujuan</th>
                                    <th class="border p-3">User</th>
                                    <th class="border p-3">Perubahan</th>
                                    <th class="border p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stockKeluars as $stock)
                                    @php($pending = collect($stock->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval'))
                                    <tr>
                                        <td class="border p-3">{{ $stock->out_date->format('d/m/Y') }}</td>
                                        <td class="border p-3">{{ $stock->barang->name }}</td>
                                        <td class="border p-3 text-right font-bold">{{ number_format($stock->quantity_out) }}</td>
                                        <td class="border p-3">{{ $stock->purpose ?? '-' }}</td>
                                        <td class="border p-3">{{ $stock->user->name }}</td>
                                        <td class="border p-3">
                                            @if($pending->isNotEmpty())
                                                @include('inventory.partials.pending-changes', [
                                                    'model' => $stock,
                                                    'pending' => $pending,
                                                    'fields' => [
                                                        'quantity_out' => ['label' => 'Qty', 'type' => 'number'],
                                                        'out_date' => ['label' => 'Tanggal', 'type' => 'date'],
                                                        'notes' => ['label' => 'Catatan'],
                                                    ],
                                                ])
                                            @else
                                                <span class="text-orange-600 font-semibold">Data baru menunggu approval</span>
                                            @endif
                                        </td>
                                        <td class="border p-3 space-x-1 whitespace-nowrap">
                                            @if(auth()->user()->canApproveStockRecord($stock))
                                                <form method="POST" action="{{ route('inventory.stock-keluars.update', $stock) }}" class="inline">
                                                    @csrf @method('PUT')
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600" onclick="return confirm('Setujui stock keluar ini?')">Approve</button>
                                                </form>
                                                <form method="POST" action="{{ route('inventory.stock-keluars.update', $stock) }}" class="inline">
                                                    @csrf @method('PUT')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600" onclick="return confirm('Tolak stock keluar ini?')">Reject</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-500">Tidak dapat approval</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="border p-3 text-center text-gray-500">Tidak ada stock keluar yang menunggu approval.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $stockKeluars->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

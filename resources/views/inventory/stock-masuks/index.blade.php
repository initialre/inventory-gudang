@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row justify-between mb-6 gap-4 items-end">
                    <h1 class="text-2xl font-bold self-center lg:self-auto">Riwayat Stock Masuk</h1>
                    @if(auth()->user()->canInputStock())
                        <a href="{{ route('inventory.stock-masuks.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 whitespace-nowrap">Input Baru</a>
                    @endif
                </div>

                <form method="GET" action="{{ route('inventory.stock-masuks.index') }}" class="mb-4 flex flex-wrap gap-2 items-center">
                    <input type="text" name="search" placeholder="Cari nama barang..." value="{{ request('search') }}" class="border rounded px-4 py-2 flex-1 min-w-[220px]">
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="border rounded px-3 py-2">
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="border rounded px-3 py-2">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Filter</button>
                    @if(request('search') || request('from_date') || request('to_date'))
                        <a href="{{ route('inventory.stock-masuks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Clear</a>
                    @endif
                    <a href="{{ route('inventory.stock-masuks.export', request()->all()) }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Export Excel</a>
                </form>

                <table class="w-full border-collapse border">
                    <thead>
                        <tr>
                            <th class="border p-3">Tanggal</th>
                            <th class="border p-3">Barang</th>
                            <th class="border p-3">Qty</th>
                            <th class="border p-3">Unit</th>
                            <th class="border p-3">Harga/Unit</th>
                            <th class="border p-3">Total</th>
                            <th class="border p-3">Expired</th>
                            <th class="border p-3">Supplier</th>
                            <th class="border p-3">Departemen</th>
                            <th class="border p-3">Catatan</th>
                            <th class="border p-3">User</th>
                            <th class="border p-3">Status</th>
                            <th class="border p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockMasuks as $stock)
                            @php($pending = collect($stock->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval'))
                            <tr>
                                <td class="border p-3">{{ $stock->entry_date->format('d/m/Y') }}</td>
                                <td class="border p-3">{{ $stock->barang->name }}</td>
                                <td class="border p-3">{{ number_format($stock->quantity) }}</td>
                                <td class="border p-3">{{ $stock->barang->unit }}</td>
                                <td class="border p-3">Rp {{ number_format($stock->price_per_unit, 0, ',', '.') }}</td>
                                <td class="border p-3 font-bold">Rp {{ number_format($stock->total_price, 0, ',', '.') }}</td>
                                <td class="border p-3">
                                    @if($stock->expiry_date)
                                        {{ $stock->expiry_date->format('d/m/Y') }}
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="border p-3">{{ $stock->supplier?->name ?? $stock->barang->supplier?->name ?? '-' }}</td>
                                <td class="border p-3">{{ $stock->department ?? '-' }}</td>
                                <td class="border p-3">{{ $stock->notes ?? '-' }}</td>
                                <td class="border p-3">{{ $stock->user->name }}</td>
                                <td class="border p-3">
                                    @if($stock->approval_action === 'rejected')
                                        <span class="text-red-600">Ditolak</span><br>
                                        <small class="text-gray-500">oleh {{ $stock->approvedBy?->name }}</small>
                                    @elseif($stock->approval_action === 'approved')
                                        <span class="text-green-600">Disetujui</span><br>
                                        <small class="text-gray-500">oleh {{ $stock->approvedBy?->name }}</small>
                                    @elseif($stock->status == 'pending')
                                        <span class="text-orange-600 font-bold">belum diedit</span><br>
                                        <small class="text-orange-600 font-semibold">menunggu approval</small>
                                    @elseif($stock->status == 'approved')
                                        <span class="text-green-600">Disetujui</span><br>
                                        <small class="text-gray-500">oleh {{ $stock->approvedBy?->name }}</small>
                                    @elseif($stock->status == 'rejected')
                                        <span class="text-red-600">Ditolak</span><br>
                                        <small class="text-gray-500">oleh {{ $stock->approvedBy?->name }}</small>
                                    @endif
                                    @if($pending->isNotEmpty())
                                        <br><small class="text-orange-600 font-semibold">menunggu approval</small>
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
                                    @endif
                                </td>
                                <td class="border p-3 space-x-1">
                                    @if(($stock->status == 'pending' || $pending->isNotEmpty()) && auth()->user()->canApproveStockRecord($stock))
                                            <form method="POST" action="{{ route('inventory.stock-masuks.update', $stock) }}" class="inline">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600" onclick="return confirm('Setujui?')">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('inventory.stock-masuks.update', $stock) }}" class="inline">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600" onclick="return confirm('Tolak?')">Reject</button>
                                            </form>
                                    @elseif(($stock->status == 'pending' || $pending->isNotEmpty()) && auth()->user()->canApproveStock())
                                        <span class="text-xs text-gray-500">Sudah pernah approval</span>
                                    @elseif(auth()->user()->canInputStock())
                                        <a href="{{ route('inventory.stock-masuks.edit', $stock) }}" class="bg-yellow-500 text-white px-2 py-1 rounded text-xs hover:bg-yellow-600">Edit</a>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="border p-3 text-center">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $stockMasuks->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

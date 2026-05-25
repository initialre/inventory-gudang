@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row justify-between mb-6 gap-4 items-end">
                    <h1 class="text-2xl font-bold self-center lg:self-auto">Laporan Barang</h1>
                </div>

                <form method="GET" action="{{ route('inventory.reports.barang') }}" class="mb-4 flex flex-wrap gap-2 items-center">
                    <input type="text" name="search" placeholder="Cari kode atau barang..." value="{{ request('search') }}" class="border rounded px-4 py-2 flex-1 min-w-[220px]">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Filter</button>
                    @if(request('search'))
                        <a href="{{ route('inventory.reports.barang') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Clear</a>
                    @endif
                    <a href="{{ route('inventory.reports.barang.export', request()->only('search')) }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Export Excel</a>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr>
                                <th class="border p-3 text-left">Kode Barang</th>
                                <th class="border p-3 text-left">Barang</th>
                                <th class="border p-3 text-right">Qty</th>
                                <th class="border p-3 text-left">Unit Satuan</th>
                                <th class="border p-3 text-left">Expired</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangRows as $row)
                                <tr>
                                    @php($barang = $row->barang)
                                    <td class="border p-3">{{ $barang->kode_barang ?? '-' }}</td>
                                    <td class="border p-3">{{ $barang->name }}</td>
                                    <td class="border p-3 text-right font-bold {{ $row->qty < 10 ? 'text-red-600' : '' }}">{{ number_format($row->qty) }}</td>
                                    <td class="border p-3">{{ $barang->unit }}</td>
                                    <td class="border p-3">
                                        @if($row->expiry_date)
                                            {{ $row->expiry_date->format('d/m/Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border p-3 text-center">Tidak ada data {{ request('search') ? 'yang cocok pencarian' : '' }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $barangs->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row justify-between mb-6 gap-4 items-end">
                    <h1 class="text-2xl font-bold self-center lg:self-auto">Daftar Barang</h1>
                    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                        <div class="flex gap-2 flex-wrap">
                            @if(auth()->user()->canEditBarang())
                                <a href="{{ route('inventory.barang.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 whitespace-nowrap">Tambah Barang</a>
                            @endif
                        </div>
                        <form method="GET" class="flex gap-2" style="min-width: 300px;">
                            <input type="text" name="search" placeholder="Cari nama barang..." value="{{ request('search') }}" class="border rounded px-4 py-2 flex-1">
                            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cari</button>
                            @if(request('search'))
                                <a href="{{ route('inventory.barang.index') }}" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Clear</a>
                            @endif
                        </form>
                    </div>
                </div>

                <table class="w-full border-collapse border">
                    <thead>
                        <tr>
                            <th class="border p-3">Kode Barang</th>
                            <th class="border p-3">Nama Barang</th>
                            <th class="border p-3">Departemen</th>
                            <th class="border p-3">Stock</th>
                            <th class="border p-3">Unit</th>
                            <th class="border p-3">Expired Terdekat</th>
                            <th class="border p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $barang)
                            <tr>
                                <td class="border p-3">{{ $barang->kode_barang ?? '-' }}</td>
                                <td class="border p-3">{{ $barang->name }}</td>
                                <td class="border p-3">{{ $barang->department ?? '-' }}</td>
                                <td class="border p-3 font-bold {{ $barang->current_stock < 10 ? 'text-red-600' : '' }}">{{ $barang->current_stock }}</td>
                                <td class="border p-3">{{ $barang->unit }}</td>
                                <td class="border p-3">
                                    @if($barang->nearest_expired && $barang->nearest_expired->addDays(30) >= now())
                                        <span class="text-orange-600 font-bold">{{ $barang->nearest_expired->format('d/m/Y') }}</span>
                                    @elseif($barang->nearest_expired)
                                        <span class="text-gray-600">{{ $barang->nearest_expired->format('d/m/Y') }}</span>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="border p-3 space-x-1">
                                    <a href="{{ route('inventory.barang.show', $barang) }}" class="bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600">Detail</a>
                                    @if(auth()->user()->canEditBarang() && $barang->current_stock == 0)
                                        <a href="{{ route('inventory.barang.edit', $barang) }}" class="bg-yellow-500 text-white px-2 py-1 rounded text-xs hover:bg-yellow-600">Edit</a>
                                    @endif
                                    @if(auth()->user()->canDeleteBarang() && $barang->current_stock == 0)
                                        <form method="POST" action="{{ route('inventory.barang.destroy', $barang) }}" class="inline" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600" onclick="return confirm('Hapus barang ini?')">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="border p-3 text-center">Tidak ada data {{ request('search') ? 'yang cocok pencarian' : '' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $barangs->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

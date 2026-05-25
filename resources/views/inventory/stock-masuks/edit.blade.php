@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Edit Stock Masuk</h1>
                @php($pending = collect($stockMasuk->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval'))
                <form method="POST" action="{{ route('inventory.stock-masuks.update', $stockMasuk) }}">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Barang</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $stockMasuk->barang->name }}" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Quantity *</label>
                            <input type="number" name="quantity" min="1" class="shadow appearance-none border rounded w-full py-2 px-3 @error('quantity') border-red-500 @enderror" value="{{ old('quantity', $pending->get('quantity', $stockMasuk->quantity)) }}" required>
                            @error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Unit Satuan</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $stockMasuk->barang->unit }}" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga per Unit</label>
                            <input type="number" step="0.01" name="price_per_unit" class="shadow appearance-none border rounded w-full py-2 px-3 @error('price_per_unit') border-red-500 @enderror" value="{{ old('price_per_unit', $pending->get('price_per_unit', $stockMasuk->price_per_unit)) }}">
                            @error('price_per_unit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Masuk</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $stockMasuk->entry_date->format('d/m/Y') }}" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Kadaluarsa</label>
                            <input type="date" name="expiry_date" class="shadow appearance-none border rounded w-full py-2 px-3 @error('expiry_date') border-red-500 @enderror" value="{{ old('expiry_date', $pending->has('expiry_date') ? $pending->get('expiry_date') : $stockMasuk->expiry_date?->format('Y-m-d')) }}">
                            @error('expiry_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Supplier</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $stockMasuk->supplier?->name ?? $stockMasuk->barang->supplier?->name ?? '-' }}" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Departemen</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $stockMasuk->department ?? '-' }}" readonly>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Catatan</label>
                        <input type="text" name="notes" class="shadow appearance-none border rounded w-full py-2 px-3" value="{{ old('notes', $pending->get('notes', $stockMasuk->notes)) }}" placeholder="Catatan tambahan">
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('inventory.stock-masuks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

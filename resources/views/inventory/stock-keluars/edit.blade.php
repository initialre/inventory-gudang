@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Edit Stock Keluar</h1>
                @php($pending = collect($stockKeluar->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval'))
                <form method="POST" action="{{ route('inventory.stock-keluars.update', $stockKeluar) }}">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Barang</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $stockKeluar->barang->name }}" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Qty Keluar *</label>
                            <input type="number" name="quantity_out" min="1" max="{{ $maxQuantityOut }}" class="shadow appearance-none border rounded w-full py-2 px-3 @error('quantity_out') border-red-500 @enderror" value="{{ old('quantity_out', $pending->get('quantity_out', $stockKeluar->quantity_out)) }}" required>
                            <p class="text-xs text-gray-500 mt-1">Maksimal qty yang bisa diedit: {{ number_format($maxQuantityOut) }} {{ $stockKeluar->barang->unit }}</p>
                            @error('quantity_out') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Unit Satuan</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $stockKeluar->barang->unit }}" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Keluar</label>
                            <input type="date" name="out_date" class="shadow appearance-none border rounded w-full py-2 px-3 @error('out_date') border-red-500 @enderror" value="{{ old('out_date', $pending->has('out_date') ? $pending->get('out_date') : $stockKeluar->out_date?->format('Y-m-d')) }}">
                            @error('out_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Departemen</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $stockKeluar->department ?? '-' }}" readonly>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tujuan</label>
                        <input type="text" name="purpose" class="shadow appearance-none border rounded w-full py-2 px-3 @error('purpose') border-red-500 @enderror" value="{{ old('purpose', $pending->get('purpose', $stockKeluar->purpose)) }}" placeholder="Jual, Dipakai, Transfer, dll" maxlength="100">
                        @error('purpose') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Catatan</label>
                        <textarea name="notes" class="shadow appearance-none border rounded w-full py-2 px-3" rows="3">{{ old('notes', $pending->get('notes', $stockKeluar->notes)) }}</textarea>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('inventory.stock-keluars.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Tambah Barang Baru</h1>
                <form method="POST" action="{{ route('inventory.barang.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang *</label>
                        <input type="text" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror" value="{{ old('name') }}" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Departemen</label>
                        <div class="flex gap-2">
                            <select name="department" class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="">-- Pilih Departemen --</option>
                                <option value="Kitchen" {{ old('department') == 'Kitchen' ? 'selected' : '' }}>Kitchen</option>
                                <option value="Bar" {{ old('department') == 'Bar' ? 'selected' : '' }}>Bar</option>
                                <option value="Service" {{ old('department') == 'Service' ? 'selected' : '' }}>Service</option>
                            </select>
                            <span>atau</span>
                            <input type="text" name="new_department" class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Nama departemen baru">
                        </div>
                        @error('department') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Unit (pcs/kg/gr/kaleng) *</label>
                        <input type="text" name="unit" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('unit') border-red-500 @enderror" value="{{ old('unit') }}" required>
                        @error('unit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Stok Awal *</label>
                        <input type="number" name="initial_stock_quantity" min="0" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('initial_stock_quantity') border-red-500 @enderror" value="{{ old('initial_stock_quantity', 0) }}" required>
                        @error('initial_stock_quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Kadaluarsa (opsional)</label>
                        <input type="date" name="initial_expiry_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('initial_expiry_date') border-red-500 @enderror" value="{{ old('initial_expiry_date') }}">
                        @error('initial_expiry_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ada kadaluarsa</p>
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('inventory.barang.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        <div class="space-x-2">
                            <button type="submit" name="action" value="save" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan</button>
                            <button type="submit" name="action" value="save_new" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Simpan + Baru</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection


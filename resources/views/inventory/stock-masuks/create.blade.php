@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">{{ $quickMode ? 'Quick Input - ' . $barang->name : 'Input Stock Masuk' }}</h1>
                <form method="POST" action="{{ route('inventory.stock-masuks.store') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Barang *</label>
                            @if($quickMode)
                                <input type="text" name="barang_name" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="{{ $barang->name }}" readonly>
                                <input type="hidden" name="existing_barang_id" value="{{ $barang->id }}">
                            @else
                                <div class="flex gap-2">
                                    <select name="existing_barang_id" class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" onchange="loadBarang(this.value)">
                                        <option value="">-- Pilih Barang Existing --</option>
                                        @foreach($barangs as $b)
                                            <option value="{{ $b->id }}" data-unit="{{ $b->unit }}" data-dept="{{ $b->department }}">{{ $b->name }}</option>
                                        @endforeach
                                    </select>
                                    <span>atau</span>
                                    <input type="text" name="barang_name" class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Nama barang baru">
                                </div>
                            @endif
                            @error('barang_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            @error('existing_barang_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Quantity *</label>
                            <input type="number" name="quantity" min="1" class="shadow appearance-none border rounded w-full py-2 px-3 @error('quantity') border-red-500 @enderror" value="{{ old('quantity', 1) }}" required>
                            @error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Unit Satuan *</label>
                            <input type="text" name="unit" class="shadow appearance-none border rounded w-full py-2 px-3 @error('unit') border-red-500 @enderror" value="{{ old('unit') }}" required>
                            @error('unit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga per Unit</label>
                            <input type="number" step="0.01" name="price_per_unit" class="shadow appearance-none border rounded w-full py-2 px-3 @error('price_per_unit') border-red-500 @enderror" value="{{ old('price_per_unit', 0) }}">
                            @error('price_per_unit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Masuk *</label>
                            <input type="date" name="entry_date" class="shadow appearance-none border rounded w-full py-2 px-3 @error('entry_date') border-red-500 @enderror" value="{{ old('entry_date', today()->format('Y-m-d')) }}" required>
                            @error('entry_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Kadaluarsa</label>
                            <input type="date" name="expiry_date" class="shadow appearance-none border rounded w-full py-2 px-3 @error('expiry_date') border-red-500 @enderror" value="{{ old('expiry_date') }}">
                            @error('expiry_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Departemen</label>
                            <div class="flex gap-2">
                                @if($quickMode)
                                    <input type="text" name="department" class="shadow appearance-none border rounded flex-1 py-2 px-3 bg-gray-100" value="{{ $barang->department }}" readonly>
                                @else
                                    <select name="department" class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                        <option value="">-- Pilih Departemen --</option>
                                        @foreach(['Kitchen', 'Bar', 'Service'] as $dept)
                                            <option value="{{ $dept }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                    <span>atau</span>
                                    <input type="text" name="new_department" class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Nama departemen baru">
                                @endif
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Supplier</label>
                            <div class="flex gap-2">
                                <select name="supplier_id" class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="">-- Pilih Supplier Existing --</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                                <span>atau</span>
                                <input type="text" name="supplier_name" class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Nama supplier baru">
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Catatan (opsional)</label>
                        <input type="text" name="notes" class="shadow appearance-none border rounded w-full py-2 px-3" value="{{ old('notes') }}" placeholder="Catatan tambahan">
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('inventory.stock-masuks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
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

<script>
function loadBarang(id) {
    if (id) {
        const option = document.querySelector(`option[value="${id}"]`);
        const unitInput = document.querySelector('input[name="unit"]');
        const deptInput = document.querySelector('input[name="department"]');
        const deptSelect = document.querySelector('select[name="department"]');
        
        unitInput.value = option.dataset.unit || '';
        unitInput.readOnly = true;
        unitInput.classList.add('bg-gray-100');
        
        const barangDept = option.dataset.dept || '';
        if (deptSelect) {
            deptSelect.value = barangDept;
        }
        if (deptInput) {
            deptInput.value = barangDept;
            deptInput.readOnly = true;
            deptInput.classList.add('bg-gray-100');
        }
    } else {
        const unitInput = document.querySelector('input[name="unit"]');
        const deptInput = document.querySelector('input[name="department"]');
        const deptSelect = document.querySelector('select[name="department"]');
        
        unitInput.value = '';
        unitInput.readOnly = false;
        unitInput.classList.remove('bg-gray-100');
        
        if (deptSelect) {
            deptSelect.value = '';
        }
        if (deptInput) {
            deptInput.value = '';
            deptInput.readOnly = false;
            deptInput.classList.remove('bg-gray-100');
        }
    }
}
</script>
@endsection

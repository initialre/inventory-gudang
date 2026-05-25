@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Dashboard Super User</h1>
                <p>Full access mode.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                    <a href="{{ route('inventory.superuser.users') }}" class="bg-orange-500 text-white p-4 rounded hover:bg-orange-600">
                        Kelola Users
                    </a>
                    <a href="{{ route('inventory.barang.index') }}" class="bg-blue-500 text-white p-4 rounded hover:bg-blue-600">
                        Kelola Barang
                    </a>
                    <a href="{{ route('inventory.reports.daily') }}" class="bg-indigo-500 text-white p-4 rounded hover:bg-indigo-600">
                        Laporan
                    </a>
                    <a href="{{ route('inventory.stock-masuks.index') }}" class="bg-green-500 text-white p-4 rounded hover:bg-green-600">
                        Stock
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Laporan Harian - {{ $date }}</h1>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Masuk</h2>
                        <table class="w-full border">
                            <thead>
                                <tr><th class="border p-2">Barang</th><th class="border p-2">Qty</th><th class="border p-2">Total Harga</th></tr>
                            </thead>
                            <tbody>
                                @foreach($masuks as $masuk)
                                    <tr>
                                        <td class="border p-2">{{ $masuk->barang->name }}</td>
                                        <td class="border p-2">{{ $masuk->quantity }}</td>
                                        <td class="border p-2">Rp {{ number_format($masuk->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Keluar</h2>
                        <table class="w-full border">
                            <thead>
                                <tr><th class="border p-2">Barang</th><th class="border p-2">Qty</th><th class="border p-2">Keterangan</th></tr>
                            </thead>
                            <tbody>
                                @foreach($keluars as $keluar)
                                    <tr>
                                        <td class="border p-2">{{ $keluar->barang->name }}</td>
                                        <td class="border p-2">{{ $keluar->quantity_out }}</td>
                                        <td class="border p-2">{{ $keluar->purpose }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


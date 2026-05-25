@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Report Total Belanja Per Supplier</h1>

                <table class="w-full border-collapse border mb-6">
                    <thead>
                        <tr>
                            <th class="border p-3">Supplier</th>
                            <th class="border p-3">Total Belanja</th>
                            <th class="border p-3">Jumlah Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($supplierReports as $report)
                            <tr>
                                <td class="border p-3 font-bold">{{ $report->supplier_name }}</td>
                                <td class="border p-3">Rp {{ number_format($report->total_price, 0, ',', '.') }}</td>
                                <td class="border p-3">{{ $report->transaksi_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="border p-3 text-center">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="bg-gray-100 p-4 rounded">
                    <h3 class="font-bold text-xl mb-2">TOTAL SEMUA SUPPLIER</h3>
                    <p class="text-3xl font-bold text-green-600">Rp {{ number_format($totalAll, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


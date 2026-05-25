@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Laporan Bulanan</h1>
                
                <form method="GET" class="mb-6">
                    <div class="flex flex-wrap gap-4">
                        <input type="text" name="search" placeholder="Cari kode/nama barang..." value="{{ $search }}" class="border rounded px-4 py-2 min-w-[220px]">
                        <select name="department" class="border rounded px-4 py-2">
                            <option value="">Semua Departemen</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ $department == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                            @endforeach
                        </select>
                        <select name="year" class="border rounded px-4 py-2">
                            <option value="{{ $year }}">{{ $year }}</option>
                            <option value="{{ $year - 1 }}">{{ $year - 1 }}</option>
                        </select>
                        <select name="month" class="border rounded px-4 py-2">
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$i,1)) }}</option>
                            @endfor
                        </select>
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Tampilkan</button>
                        @if($search || $department || request('year') || request('month'))
                            <a href="{{ route('inventory.reports.monthly') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Clear</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr>
                                <th class="border p-3 bg-gray-100">Kode</th>
                                <th class="border p-3 bg-gray-100">Barang</th>
                                <th class="border p-3 bg-gray-100">Departemen</th>
                                <th class="border p-3 bg-gray-100">Masuk</th>
                                <th class="border p-3 bg-gray-100">Keluar</th>
                                <th class="border p-3 bg-gray-100">Saldo</th>
                                <th class="border p-3 bg-gray-100">Nilai Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailyData as $item)
                                <tr>
                                    <td class="border p-3">{{ $item->kode_barang ?? '-' }}</td>
                                    <td class="border p-3 font-medium">{{ $item->barang_name }}</td>
                                    <td class="border p-3">{{ $item->department ?? '-' }}</td>
                                    <td class="border p-3 text-right">{{ number_format($item->masuk_qty ?? 0) }}</td>
                                    <td class="border p-3 text-right">{{ number_format($item->keluar_qty ?? 0) }}</td>
                                    <td class="border p-3 text-right font-bold">{{ number_format($item->saldo ?? 0) }}</td>
                                    <td class="border p-3">Rp {{ number_format($item->nilai_masuk ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border p-3 text-center">Tidak ada data bulan ini</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100 font-bold">
                                <td colspan="3" class="border p-3">TOTAL</td>
                                <td class="border p-3 text-right">{{ number_format($dailyData->sum(fn($item) => $item->masuk_qty ?? 0)) }}</td>
                                <td class="border p-3 text-right">{{ number_format($dailyData->sum(fn($item) => $item->keluar_qty ?? 0)) }}</td>
                                <td class="border p-3 text-right">{{ number_format($dailyData->sum(fn($item) => $item->saldo ?? 0)) }}</td>
                                <td class="border p-3">Rp {{ number_format($dailyData->sum(fn($item) => $item->nilai_masuk ?? 0), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


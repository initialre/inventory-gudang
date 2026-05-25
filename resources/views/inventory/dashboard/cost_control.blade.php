@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Dashboard Cost Control</h1>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Grafik Masuk/Keluar Bulanan</h2>
                        <canvas id="stockChart" width="400" height="200"></canvas>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Laporan Cepat</h2>
                        <a href="{{ route('inventory.reports.daily') }}" class="bg-indigo-500 text-white px-4 py-2 rounded mr-2">Harian</a>
                        <a href="{{ route('inventory.reports.monthly') }}" class="bg-purple-500 text-white px-4 py-2 rounded">Bulanan</a>
                    </div>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    const ctx = document.getElementById('stockChart').getContext('2d');
                    const chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr'],
                            datasets: [{
                                label: 'Masuk',
                                data: [65, 59, 80, 81],
                                borderColor: 'green',
                                tension: 0.1
                            }, {
                                label: 'Keluar',
                                data: [28, 48, 40, 19],
                                borderColor: 'red',
                                tension: 0.1
                            }]
                        },
                        options: {
                            responsive: true,
                        }
                    });
                </script>
            </div>
        </div>
    </div>
</div>
@endsection


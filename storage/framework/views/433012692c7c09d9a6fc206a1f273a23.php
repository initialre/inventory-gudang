

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Dashboard Staff Gudang</h1>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <a href="<?php echo e(route('inventory.barang.index')); ?>" class="bg-blue-500 text-white p-6 rounded-lg text-center hover:bg-blue-600">
                        <h3 class="text-lg font-semibold">Kelola Barang</h3>
                        <p>Daftar / Tambah Barang</p>
                    </a>
                    <a href="<?php echo e(route('inventory.stock-masuks.index')); ?>" class="bg-green-500 text-white p-6 rounded-lg text-center hover:bg-green-600">
                        <h3 class="text-lg font-semibold">Stock Masuk</h3>
                        <p>Input Barang Masuk</p>
                    </a>
                    <a href="<?php echo e(route('inventory.stock-keluars.index')); ?>" class="bg-red-500 text-white p-6 rounded-lg text-center hover:bg-red-600">
                        <h3 class="text-lg font-semibold">Stock Keluar</h3>
                        <p>Catat Barang Keluar (FEFO/FIFO)</p>
                    </a>
                </div>
                
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4 text-orange-800">Stock Aktif dengan Expired (<6 bulan)</h2>
                    <?php
                    $expiringStock = \App\Models\StockMasuk::with(['barang', 'barang.stockMasuks', 'barang.stockKeluars'])
                            ->whereNotNull('expiry_date')
                            ->where('expiry_date', '<=', now()->addMonths(6))
                            ->whereRaw('quantity > COALESCE((SELECT SUM(quantity_out) FROM stock_keluars WHERE barang_id = stock_masuks.barang_id), 0)')
                            ->get()
                            ->groupBy('barang_id')
                            ->map(function ($group) {
                                $barang = $group->first()->barang;
                                $total_in = $barang->stockMasuks->sum('quantity');
                                $total_out = $barang->stockKeluars->sum('quantity_out');
                                return [
                                    'barang' => $barang,
                                    'qty' => $total_in - $total_out,
                                    'expiry' => $group->sortBy('expiry_date')->first()->expiry_date
                                ];
                            });
                    ?>
                    <?php if($expiringStock->isEmpty()): ?>
                        <p class="text-green-600 font-semibold">Tidak ada stock yang expired dalam 6 bulan. ✅</p>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full bg-white border rounded-lg">
                                <thead>
                                    <tr class="bg-orange-100">
                                        <th class="border p-3 text-left">Barang</th>
                                        <th class="border p-3 text-left">Qty Stock</th>
                                        <th class="border p-3 text-left">Expired Terdekat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $expiringStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="border p-3 font-medium"><?php echo e($data['barang']->name); ?></td>
                                            <td class="border p-3 font-bold text-orange-600"><?php echo e(number_format($data['qty'])); ?> <?php echo e($data['barang']->unit); ?></td>
                                            <td class="border p-3 font-bold text-red-600"><?php echo e($data['expiry']->format('d/m/Y')); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/dashboard/staff.blade.php ENDPATH**/ ?>
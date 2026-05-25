<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Detail Barang</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <h2 class="text-lg font-semibold mb-3">Informasi Barang</h2>
                        <div class="space-y-2">
                            <p><span class="font-medium">Kode Barang:</span> <?php echo e($barang->kode_barang ?? '-'); ?></p>
                            <p><span class="font-medium">Nama Barang:</span> <?php echo e($barang->name); ?></p>
                            <p><span class="font-medium">Departemen:</span> <?php echo e($barang->department ?? '-'); ?></p>
                            <p><span class="font-medium">Unit:</span> <?php echo e($barang->unit); ?></p>
                            <p><span class="font-medium">Supplier:</span> <?php echo e($barang->supplier?->name ?? '-'); ?></p>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold mb-3">Status Stok</h2>
                        <div class="space-y-2">
                            <p>
                                <span class="font-medium"><?php echo e($fromDate || $toDate ? 'Stock Pada Range:' : 'Stock Saat Ini:'); ?></span>
                                <span class="font-bold"><?php echo e(number_format($detailCurrentStock)); ?> <?php echo e($barang->unit); ?></span>
                            </p>
                            <p><span class="font-medium">Total Stock Masuk:</span> <?php echo e(number_format($detailStockMasuk)); ?> <?php echo e($barang->unit); ?></p>
                            <p><span class="font-medium">Total Stock Keluar:</span> <?php echo e(number_format($detailStockKeluar)); ?> <?php echo e($barang->unit); ?></p>
                            <p><span class="font-medium">Expired Terdekat:</span> 
                                <?php if($barang->nearest_expired): ?>
                                    <?php echo e($barang->nearest_expired->format('d/m/Y')); ?>

                                <?php else: ?>
                                    <span class="text-gray-500">-</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Stock Berdasarkan Expired</h2>
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border p-2 text-left">Tanggal Expired</th>
                                <th class="border p-2 text-right">Stock Masuk</th>
                                <th class="border p-2 text-right">Stock Keluar</th>
                                <th class="border p-2 text-right">Tersedia</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $stockByExpiry; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="border p-2"><?php echo e($stock->expiry_date ? \Carbon\Carbon::parse($stock->expiry_date)->format('d/m/Y') : 'Tidak ada'); ?></td>
                                    <td class="border p-2 text-right"><?php echo e(number_format($stock->total_qty)); ?></td>
                                    <td class="border p-2 text-right"><?php echo e(number_format($stock->out_qty)); ?></td>
                                    <td class="border p-2 text-right"><?php echo e(number_format($stock->available)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="border p-2 text-center">Tidak ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Filter Tanggal</h2>
                    <form method="GET" class="flex flex-wrap gap-2 items-center">
                        <input type="date" name="from_date" value="<?php echo e($fromDate); ?>" class="border rounded px-2 py-1">
                        <input type="date" name="to_date" value="<?php echo e($toDate); ?>" class="border rounded px-2 py-1">
                        <button type="submit" class="bg-gray-500 text-white px-3 py-1 rounded">Filter</button>
                        <?php if($fromDate || $toDate): ?>
                            <a href="<?php echo e(route('inventory.barang.show', $barang)); ?>" class="bg-red-500 text-white px-3 py-1 rounded">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Ringkasan Harga Semua Supplier</h2>
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border p-2 text-right">Jumlah Transaksi</th>
                                <th class="border p-2 text-right">Harga Terendah</th>
                                <th class="border p-2 text-right">Harga Tertinggi</th>
                                <th class="border p-2 text-right">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($combinedSupplierPriceStats && $combinedSupplierPriceStats->count > 0): ?>
                                <tr>
                                    <td class="border p-2 text-right"><?php echo e($combinedSupplierPriceStats->count); ?></td>
                                    <td class="border p-2 text-right">Rp <?php echo e(number_format($combinedSupplierPriceStats->min_price, 0, ',', '.')); ?></td>
                                    <td class="border p-2 text-right">Rp <?php echo e(number_format($combinedSupplierPriceStats->max_price, 0, ',', '.')); ?></td>
                                    <td class="border p-2 text-right">Rp <?php echo e(number_format($combinedSupplierPriceStats->avg_price, 0, ',', '.')); ?></td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="border p-2 text-center">Tidak ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($supplierStats->isNotEmpty()): ?>
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Data Supplier</h2>
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border p-2 text-left">Supplier</th>
                                <th class="border p-2 text-right">Jumlah Transaksi</th>
                                <th class="border p-2 text-right">Harga Terendah</th>
                                <th class="border p-2 text-right">Harga Tertinggi</th>
                                <th class="border p-2 text-right">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $supplierStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="border p-2"><?php echo e($stat->supplier?->name ?? 'Unknown'); ?></td>
                                    <td class="border p-2 text-right"><?php echo e($stat->count); ?></td>
                                    <td class="border p-2 text-right">Rp <?php echo e(number_format($stat->min_price, 0, ',', '.')); ?></td>
                                    <td class="border p-2 text-right">Rp <?php echo e(number_format($stat->max_price, 0, ',', '.')); ?></td>
                                    <td class="border p-2 text-right">Rp <?php echo e(number_format($stat->avg_price, 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-3">Riwayat Stok</h2>

                    <div class="mb-4">
                        <h3 class="font-medium mb-2">Stock Masuk</h3>
                        <table class="w-full border-collapse border text-sm">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="border p-1">Tanggal</th>
                                    <th class="border p-1">Qty</th>
                                    <th class="border p-1">Harga/Unit</th>
                                    <th class="border p-1">Supplier</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $stockIn; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $masuk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="border p-1"><?php echo e($masuk->entry_date->format('d/m/Y')); ?></td>
                                        <td class="border p-1 text-right"><?php echo e(number_format($masuk->quantity)); ?></td>
                                        <td class="border p-1 text-right">Rp <?php echo e(number_format($masuk->price_per_unit, 0, ',', '.')); ?></td>
                                        <td class="border p-1"><?php echo e($masuk->supplier?->name ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="4" class="border p-2 text-center">Tidak ada data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div>
                        <h3 class="font-medium mb-2">Stock Keluar</h3>
                        <table class="w-full border-collapse border text-sm">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="border p-1">Tanggal</th>
                                    <th class="border p-1">Qty</th>
                                    <th class="border p-1">Tujuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $stockOut; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keluar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="border p-1"><?php echo e($keluar->out_date->format('d/m/Y')); ?></td>
                                        <td class="border p-1 text-right"><?php echo e(number_format($keluar->quantity_out)); ?></td>
                                        <td class="border p-1"><?php echo e($keluar->purpose ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="3" class="border p-2 text-center">Tidak ada data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-6">
                    <a href="<?php echo e(route('inventory.barang.index')); ?>" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali</a>
                    <div class="space-x-2">
                        <a href="<?php echo e(route('inventory.barang.edit', $barang)); ?>" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/barang/show.blade.php ENDPATH**/ ?>
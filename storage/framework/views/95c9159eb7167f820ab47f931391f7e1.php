<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row justify-between mb-6 gap-4 items-end">
                    <h1 class="text-2xl font-bold self-center lg:self-auto">Laporan Barang</h1>
                </div>

                <form method="GET" action="<?php echo e(route('inventory.reports.barang')); ?>" class="mb-4 flex flex-wrap gap-2 items-center">
                    <input type="text" name="search" placeholder="Cari kode atau barang..." value="<?php echo e(request('search')); ?>" class="border rounded px-4 py-2 flex-1 min-w-[220px]">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Filter</button>
                    <?php if(request('search')): ?>
                        <a href="<?php echo e(route('inventory.reports.barang')); ?>" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Clear</a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('inventory.reports.barang.export', request()->only('search'))); ?>" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Export Excel</a>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr>
                                <th class="border p-3 text-left">Kode Barang</th>
                                <th class="border p-3 text-left">Barang</th>
                                <th class="border p-3 text-right">Qty</th>
                                <th class="border p-3 text-left">Unit Satuan</th>
                                <th class="border p-3 text-left">Expired</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $barangRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <?php ($barang = $row->barang); ?>
                                    <td class="border p-3"><?php echo e($barang->kode_barang ?? '-'); ?></td>
                                    <td class="border p-3"><?php echo e($barang->name); ?></td>
                                    <td class="border p-3 text-right font-bold <?php echo e($row->qty < 10 ? 'text-red-600' : ''); ?>"><?php echo e(number_format($row->qty)); ?></td>
                                    <td class="border p-3"><?php echo e($barang->unit); ?></td>
                                    <td class="border p-3">
                                        <?php if($row->expiry_date): ?>
                                            <?php echo e($row->expiry_date->format('d/m/Y')); ?>

                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="border p-3 text-center">Tidak ada data <?php echo e(request('search') ? 'yang cocok pencarian' : ''); ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <?php echo e($barangs->withQueryString()->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/reports/barang.blade.php ENDPATH**/ ?>
<?php
    $colorClasses = [
        'blue' => 'border-blue-200 bg-blue-50 text-blue-700 hover:border-blue-300 hover:bg-blue-100',
        'green' => 'border-green-200 bg-green-50 text-green-700 hover:border-green-300 hover:bg-green-100',
        'red' => 'border-red-200 bg-red-50 text-red-700 hover:border-red-300 hover:bg-red-100',
        'orange' => 'border-orange-200 bg-orange-50 text-orange-700 hover:border-orange-300 hover:bg-orange-100',
        'purple' => 'border-purple-200 bg-purple-50 text-purple-700 hover:border-purple-300 hover:bg-purple-100',
        'indigo' => 'border-indigo-200 bg-indigo-50 text-indigo-700 hover:border-indigo-300 hover:bg-indigo-100',
        'slate' => 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300 hover:bg-slate-100',
    ];
?>

<?php $__env->startSection('content'); ?>
<div class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between gap-4">
                    <h1 class="text-xl font-bold text-gray-900">Menu Akses</h1>
                    <div class="text-sm font-semibold text-gray-500"><?php echo e($user->roleLabel()); ?></div>
                </div>
                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                    <?php $__empty_1 = true; $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route($card['route'])); ?>"
                           class="block rounded-lg border p-5 shadow-sm transition hover:-translate-y-0.5 <?php echo e($colorClasses[$card['color']] ?? $colorClasses['slate']); ?>">
                            <div class="text-base font-semibold"><?php echo e($card['title']); ?></div>
                            <div class="mt-2 text-sm leading-5 text-gray-700"><?php echo e($card['description']); ?></div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-5 text-sm text-gray-600">
                            Belum ada menu yang bisa diakses.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Expired &lt; 3 Bulan</h2>
                        <p class="text-sm text-gray-500">Barang dengan stok tersedia dan tanggal expired dalam 3 bulan ke depan.</p>
                    </div>
                    <a href="<?php echo e(route('inventory.reports.barang')); ?>" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat laporan barang</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border p-3 text-left">Kode Barang</th>
                                <th class="border p-3 text-left">Barang</th>
                                <th class="border p-3 text-right">Qty</th>
                                <th class="border p-3 text-left">Unit Satuan</th>
                                <th class="border p-3 text-left">Expired</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $expiringStocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="border p-3"><?php echo e($stock->barang->kode_barang ?? '-'); ?></td>
                                    <td class="border p-3"><?php echo e($stock->barang->name); ?></td>
                                    <td class="border p-3 text-right font-bold <?php echo e($stock->qty < 10 ? 'text-red-600' : ''); ?>"><?php echo e(number_format($stock->qty)); ?></td>
                                    <td class="border p-3"><?php echo e($stock->barang->unit); ?></td>
                                    <td class="border p-3 text-orange-700 font-semibold"><?php echo e($stock->expiry_date->format('d/m/Y')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="border p-3 text-center text-gray-500">Tidak ada barang expired kurang dari 3 bulan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/dashboard/index.blade.php ENDPATH**/ ?>
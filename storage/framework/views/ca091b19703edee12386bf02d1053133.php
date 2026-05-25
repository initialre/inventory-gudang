

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Laporan Bulanan</h1>
                
                <form method="GET" class="mb-6">
                    <div class="flex flex-wrap gap-4">
                        <input type="text" name="search" placeholder="Cari kode/nama barang..." value="<?php echo e($search); ?>" class="border rounded px-4 py-2 min-w-[220px]">
                        <select name="department" class="border rounded px-4 py-2">
                            <option value="">Semua Departemen</option>
                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dept); ?>" <?php echo e($department == $dept ? 'selected' : ''); ?>><?php echo e($dept); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <select name="year" class="border rounded px-4 py-2">
                            <option value="<?php echo e($year); ?>"><?php echo e($year); ?></option>
                            <option value="<?php echo e($year - 1); ?>"><?php echo e($year - 1); ?></option>
                        </select>
                        <select name="month" class="border rounded px-4 py-2">
                            <?php for($i = 1; $i <= 12; $i++): ?>
                                <option value="<?php echo e($i); ?>" <?php echo e($month == $i ? 'selected' : ''); ?>><?php echo e(date('F', mktime(0,0,0,$i,1))); ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Tampilkan</button>
                        <?php if($search || $department || request('year') || request('month')): ?>
                            <a href="<?php echo e(route('inventory.reports.monthly')); ?>" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Clear</a>
                        <?php endif; ?>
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
                            <?php $__empty_1 = true; $__currentLoopData = $dailyData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="border p-3"><?php echo e($item->kode_barang ?? '-'); ?></td>
                                    <td class="border p-3 font-medium"><?php echo e($item->barang_name); ?></td>
                                    <td class="border p-3"><?php echo e($item->department ?? '-'); ?></td>
                                    <td class="border p-3 text-right"><?php echo e(number_format($item->masuk_qty ?? 0)); ?></td>
                                    <td class="border p-3 text-right"><?php echo e(number_format($item->keluar_qty ?? 0)); ?></td>
                                    <td class="border p-3 text-right font-bold"><?php echo e(number_format($item->saldo ?? 0)); ?></td>
                                    <td class="border p-3">Rp <?php echo e(number_format($item->nilai_masuk ?? 0, 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="border p-3 text-center">Tidak ada data bulan ini</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100 font-bold">
                                <td colspan="3" class="border p-3">TOTAL</td>
                                <td class="border p-3 text-right"><?php echo e(number_format($dailyData->sum(fn($item) => $item->masuk_qty ?? 0))); ?></td>
                                <td class="border p-3 text-right"><?php echo e(number_format($dailyData->sum(fn($item) => $item->keluar_qty ?? 0))); ?></td>
                                <td class="border p-3 text-right"><?php echo e(number_format($dailyData->sum(fn($item) => $item->saldo ?? 0))); ?></td>
                                <td class="border p-3">Rp <?php echo e(number_format($dailyData->sum(fn($item) => $item->nilai_masuk ?? 0), 0, ',', '.')); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/reports/monthly.blade.php ENDPATH**/ ?>
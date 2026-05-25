

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Laporan Harian - <?php echo e($date); ?></h1>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Masuk</h2>
                        <table class="w-full border">
                            <thead>
                                <tr><th class="border p-2">Barang</th><th class="border p-2">Qty</th><th class="border p-2">Total Harga</th></tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $masuks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $masuk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="border p-2"><?php echo e($masuk->barang->name); ?></td>
                                        <td class="border p-2"><?php echo e($masuk->quantity); ?></td>
                                        <td class="border p-2">Rp <?php echo e(number_format($masuk->total_price, 0, ',', '.')); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                <?php $__currentLoopData = $keluars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keluar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="border p-2"><?php echo e($keluar->barang->name); ?></td>
                                        <td class="border p-2"><?php echo e($keluar->quantity_out); ?></td>
                                        <td class="border p-2"><?php echo e($keluar->purpose); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/reports/daily.blade.php ENDPATH**/ ?>
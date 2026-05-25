

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>
                <p>Selamat datang, <?php echo e(auth()->user()->name); ?>!</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                    <a href="<?php echo e(route('inventory.barang.index')); ?>" class="bg-blue-500 text-white p-4 rounded hover:bg-blue-600">
                        Daftar Barang
                    </a>
                    <a href="<?php echo e(route('inventory.reports.daily')); ?>" class="bg-indigo-500 text-white p-4 rounded hover:bg-indigo-600">
                        Laporan Harian
                    </a>
                    <a href="<?php echo e(route('inventory.reports.monthly')); ?>" class="bg-purple-500 text-white p-4 rounded hover:bg-purple-600">
                        Laporan Bulanan
                    </a>
                    <a href="<?php echo e(route('inventory.stock-masuks.index')); ?>" class="bg-green-500 text-white p-4 rounded hover:bg-green-600">
                        Riwayat Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/dashboard/admin.blade.php ENDPATH**/ ?>
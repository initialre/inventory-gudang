<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row justify-between mb-6 gap-4 items-end">
                    <h1 class="text-2xl font-bold self-center lg:self-auto">Riwayat Stock Masuk</h1>
                    <?php if(auth()->user()->canInputStock()): ?>
                        <a href="<?php echo e(route('inventory.stock-masuks.create')); ?>" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 whitespace-nowrap">Input Baru</a>
                    <?php endif; ?>
                </div>

                <form method="GET" action="<?php echo e(route('inventory.stock-masuks.index')); ?>" class="mb-4 flex flex-wrap gap-2 items-center">
                    <input type="text" name="search" placeholder="Cari nama barang..." value="<?php echo e(request('search')); ?>" class="border rounded px-4 py-2 flex-1 min-w-[220px]">
                    <input type="date" name="from_date" value="<?php echo e(request('from_date')); ?>" class="border rounded px-3 py-2">
                    <input type="date" name="to_date" value="<?php echo e(request('to_date')); ?>" class="border rounded px-3 py-2">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Filter</button>
                    <?php if(request('search') || request('from_date') || request('to_date')): ?>
                        <a href="<?php echo e(route('inventory.stock-masuks.index')); ?>" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Clear</a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('inventory.stock-masuks.export', request()->all())); ?>" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Export Excel</a>
                </form>

                <table class="w-full border-collapse border">
                    <thead>
                        <tr>
                            <th class="border p-3">Tanggal</th>
                            <th class="border p-3">Barang</th>
                            <th class="border p-3">Qty</th>
                            <th class="border p-3">Unit</th>
                            <th class="border p-3">Harga/Unit</th>
                            <th class="border p-3">Total</th>
                            <th class="border p-3">Expired</th>
                            <th class="border p-3">Supplier</th>
                            <th class="border p-3">Departemen</th>
                            <th class="border p-3">Catatan</th>
                            <th class="border p-3">User</th>
                            <th class="border p-3">Status</th>
                            <th class="border p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $stockMasuks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php ($pending = collect($stock->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval')); ?>
                            <tr>
                                <td class="border p-3"><?php echo e($stock->entry_date->format('d/m/Y')); ?></td>
                                <td class="border p-3"><?php echo e($stock->barang->name); ?></td>
                                <td class="border p-3"><?php echo e(number_format($stock->quantity)); ?></td>
                                <td class="border p-3"><?php echo e($stock->barang->unit); ?></td>
                                <td class="border p-3">Rp <?php echo e(number_format($stock->price_per_unit, 0, ',', '.')); ?></td>
                                <td class="border p-3 font-bold">Rp <?php echo e(number_format($stock->total_price, 0, ',', '.')); ?></td>
                                <td class="border p-3">
                                    <?php if($stock->expiry_date): ?>
                                        <?php echo e($stock->expiry_date->format('d/m/Y')); ?>

                                    <?php else: ?>
                                        <span class="text-gray-500">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="border p-3"><?php echo e($stock->supplier?->name ?? $stock->barang->supplier?->name ?? '-'); ?></td>
                                <td class="border p-3"><?php echo e($stock->department ?? '-'); ?></td>
                                <td class="border p-3"><?php echo e($stock->notes ?? '-'); ?></td>
                                <td class="border p-3"><?php echo e($stock->user->name); ?></td>
                                <td class="border p-3">
                                    <?php if($stock->approval_action === 'rejected'): ?>
                                        <span class="text-red-600">Ditolak</span><br>
                                        <small class="text-gray-500">oleh <?php echo e($stock->approvedBy?->name); ?></small>
                                    <?php elseif($stock->approval_action === 'approved'): ?>
                                        <span class="text-green-600">Disetujui</span><br>
                                        <small class="text-gray-500">oleh <?php echo e($stock->approvedBy?->name); ?></small>
                                    <?php elseif($stock->status == 'pending'): ?>
                                        <span class="text-orange-600 font-bold">belum diedit</span><br>
                                        <small class="text-orange-600 font-semibold">menunggu approval</small>
                                    <?php elseif($stock->status == 'approved'): ?>
                                        <span class="text-green-600">Disetujui</span><br>
                                        <small class="text-gray-500">oleh <?php echo e($stock->approvedBy?->name); ?></small>
                                    <?php elseif($stock->status == 'rejected'): ?>
                                        <span class="text-red-600">Ditolak</span><br>
                                        <small class="text-gray-500">oleh <?php echo e($stock->approvedBy?->name); ?></small>
                                    <?php endif; ?>
                                    <?php if($pending->isNotEmpty()): ?>
                                        <br><small class="text-orange-600 font-semibold">menunggu approval</small>
                                        <?php echo $__env->make('inventory.partials.pending-changes', [
                                            'model' => $stock,
                                            'pending' => $pending,
                                            'fields' => [
                                                'quantity' => ['label' => 'Qty', 'type' => 'number'],
                                                'price_per_unit' => ['label' => 'Harga/Unit', 'type' => 'currency'],
                                                'total_price' => ['label' => 'Total', 'type' => 'currency'],
                                                'expiry_date' => ['label' => 'Expired', 'type' => 'date'],
                                                'notes' => ['label' => 'Catatan'],
                                            ],
                                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    <?php endif; ?>
                                </td>
                                <td class="border p-3 space-x-1">
                                    <?php if(($stock->status == 'pending' || $pending->isNotEmpty()) && auth()->user()->canApproveStockRecord($stock)): ?>
                                            <form method="POST" action="<?php echo e(route('inventory.stock-masuks.update', $stock)); ?>" class="inline">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600" onclick="return confirm('Setujui?')">Approve</button>
                                            </form>
                                            <form method="POST" action="<?php echo e(route('inventory.stock-masuks.update', $stock)); ?>" class="inline">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600" onclick="return confirm('Tolak?')">Reject</button>
                                            </form>
                                    <?php elseif(($stock->status == 'pending' || $pending->isNotEmpty()) && auth()->user()->canApproveStock()): ?>
                                        <span class="text-xs text-gray-500">Sudah pernah approval</span>
                                    <?php elseif(auth()->user()->canInputStock()): ?>
                                        <a href="<?php echo e(route('inventory.stock-masuks.edit', $stock)); ?>" class="bg-yellow-500 text-white px-2 py-1 rounded text-xs hover:bg-yellow-600">Edit</a>
                                    <?php else: ?>
                                        <span class="text-gray-500">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="13" class="border p-3 text-center">Belum ada data</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <?php echo e($stockMasuks->withQueryString()->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/stock-masuks/index.blade.php ENDPATH**/ ?>
<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Approval Stock</h1>

                <div class="mb-8">
                    <h2 class="text-lg font-semibold mb-3">Stock Masuk Pending</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border">
                            <thead>
                                <tr>
                                    <th class="border p-3">Tanggal</th>
                                    <th class="border p-3">Barang</th>
                                    <th class="border p-3">Qty</th>
                                    <th class="border p-3">Harga/Unit</th>
                                    <th class="border p-3">Supplier</th>
                                    <th class="border p-3">User</th>
                                    <th class="border p-3">Perubahan</th>
                                    <th class="border p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $stockMasuks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php ($pending = collect($stock->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval')); ?>
                                    <tr>
                                        <td class="border p-3"><?php echo e($stock->entry_date->format('d/m/Y')); ?></td>
                                        <td class="border p-3"><?php echo e($stock->barang->name); ?></td>
                                        <td class="border p-3 text-right"><?php echo e(number_format($stock->quantity)); ?></td>
                                        <td class="border p-3 text-right">Rp <?php echo e(number_format($stock->price_per_unit, 0, ',', '.')); ?></td>
                                        <td class="border p-3"><?php echo e($stock->supplier?->name ?? $stock->barang->supplier?->name ?? '-'); ?></td>
                                        <td class="border p-3"><?php echo e($stock->user->name); ?></td>
                                        <td class="border p-3">
                                            <?php if($pending->isNotEmpty()): ?>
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
                                            <?php else: ?>
                                                <span class="text-orange-600 font-semibold">Data baru menunggu approval</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="border p-3 space-x-1 whitespace-nowrap">
                                            <?php if(auth()->user()->canApproveStockRecord($stock)): ?>
                                                <form method="POST" action="<?php echo e(route('inventory.stock-masuks.update', $stock)); ?>" class="inline">
                                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600" onclick="return confirm('Setujui stock masuk ini?')">Approve</button>
                                                </form>
                                                <form method="POST" action="<?php echo e(route('inventory.stock-masuks.update', $stock)); ?>" class="inline">
                                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600" onclick="return confirm('Tolak stock masuk ini?')">Reject</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-xs text-gray-500">Tidak dapat approval</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="border p-3 text-center text-gray-500">Tidak ada stock masuk yang menunggu approval.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <?php echo e($stockMasuks->withQueryString()->links()); ?>

                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-semibold mb-3">Stock Keluar Pending</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border">
                            <thead>
                                <tr>
                                    <th class="border p-3">Tanggal</th>
                                    <th class="border p-3">Barang</th>
                                    <th class="border p-3">Qty</th>
                                    <th class="border p-3">Tujuan</th>
                                    <th class="border p-3">User</th>
                                    <th class="border p-3">Perubahan</th>
                                    <th class="border p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $stockKeluars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php ($pending = collect($stock->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval')); ?>
                                    <tr>
                                        <td class="border p-3"><?php echo e($stock->out_date->format('d/m/Y')); ?></td>
                                        <td class="border p-3"><?php echo e($stock->barang->name); ?></td>
                                        <td class="border p-3 text-right font-bold"><?php echo e(number_format($stock->quantity_out)); ?></td>
                                        <td class="border p-3"><?php echo e($stock->purpose ?? '-'); ?></td>
                                        <td class="border p-3"><?php echo e($stock->user->name); ?></td>
                                        <td class="border p-3">
                                            <?php if($pending->isNotEmpty()): ?>
                                                <?php echo $__env->make('inventory.partials.pending-changes', [
                                                    'model' => $stock,
                                                    'pending' => $pending,
                                                    'fields' => [
                                                        'quantity_out' => ['label' => 'Qty', 'type' => 'number'],
                                                        'out_date' => ['label' => 'Tanggal', 'type' => 'date'],
                                                        'notes' => ['label' => 'Catatan'],
                                                    ],
                                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                            <?php else: ?>
                                                <span class="text-orange-600 font-semibold">Data baru menunggu approval</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="border p-3 space-x-1 whitespace-nowrap">
                                            <?php if(auth()->user()->canApproveStockRecord($stock)): ?>
                                                <form method="POST" action="<?php echo e(route('inventory.stock-keluars.update', $stock)); ?>" class="inline">
                                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600" onclick="return confirm('Setujui stock keluar ini?')">Approve</button>
                                                </form>
                                                <form method="POST" action="<?php echo e(route('inventory.stock-keluars.update', $stock)); ?>" class="inline">
                                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600" onclick="return confirm('Tolak stock keluar ini?')">Reject</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-xs text-gray-500">Tidak dapat approval</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="7" class="border p-3 text-center text-gray-500">Tidak ada stock keluar yang menunggu approval.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <?php echo e($stockKeluars->withQueryString()->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/approvals/index.blade.php ENDPATH**/ ?>
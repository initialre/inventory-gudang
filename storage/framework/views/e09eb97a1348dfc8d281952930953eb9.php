<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Edit Stock Masuk</h1>
                <?php ($pending = collect($stockMasuk->pending_changes ?? [])->except('_original_status', '_edited_by', '_requires_repeat_approval')); ?>
                <form method="POST" action="<?php echo e(route('inventory.stock-masuks.update', $stockMasuk)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Barang</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="<?php echo e($stockMasuk->barang->name); ?>" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Quantity *</label>
                            <input type="number" name="quantity" min="1" class="shadow appearance-none border rounded w-full py-2 px-3 <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('quantity', $pending->get('quantity', $stockMasuk->quantity))); ?>" required>
                            <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Unit Satuan</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="<?php echo e($stockMasuk->barang->unit); ?>" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga per Unit</label>
                            <input type="number" step="0.01" name="price_per_unit" class="shadow appearance-none border rounded w-full py-2 px-3 <?php $__errorArgs = ['price_per_unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('price_per_unit', $pending->get('price_per_unit', $stockMasuk->price_per_unit))); ?>">
                            <?php $__errorArgs = ['price_per_unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Masuk</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="<?php echo e($stockMasuk->entry_date->format('d/m/Y')); ?>" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Kadaluarsa</label>
                            <input type="date" name="expiry_date" class="shadow appearance-none border rounded w-full py-2 px-3 <?php $__errorArgs = ['expiry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('expiry_date', $pending->has('expiry_date') ? $pending->get('expiry_date') : $stockMasuk->expiry_date?->format('Y-m-d'))); ?>">
                            <?php $__errorArgs = ['expiry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Supplier</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="<?php echo e($stockMasuk->supplier?->name ?? $stockMasuk->barang->supplier?->name ?? '-'); ?>" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Departemen</label>
                            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 bg-gray-100" value="<?php echo e($stockMasuk->department ?? '-'); ?>" readonly>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Catatan</label>
                        <input type="text" name="notes" class="shadow appearance-none border rounded w-full py-2 px-3" value="<?php echo e(old('notes', $pending->get('notes', $stockMasuk->notes))); ?>" placeholder="Catatan tambahan">
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="<?php echo e(route('inventory.stock-masuks.index')); ?>" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/stock-masuks/edit.blade.php ENDPATH**/ ?>
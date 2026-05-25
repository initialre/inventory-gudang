<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Kelola Users</h1>
                    <a href="<?php echo e(route('inventory.superuser.users.create')); ?>"
                       class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Tambah User</a>
                </div>

                <?php if(session('success')): ?>
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded"><?php echo e(session('error')); ?></div>
                <?php endif; ?>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border p-3 text-left">Nama</th>
                                <th class="border p-3 text-left">Email</th>
                                <th class="border p-3 text-left">Role / Label</th>
                                <?php $__currentLoopData = \App\Models\User::$allPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <th class="border p-3 text-center text-xs leading-tight" style="min-width:80px">
                                        <?php echo e($label); ?>

                                    </th>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <th class="border p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-3 font-medium"><?php echo e($user->name); ?></td>
                                    <td class="border p-3 text-gray-600"><?php echo e($user->email); ?></td>
                                    <td class="border p-3">
                                        <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">
                                            <?php echo e($user->roleLabel()); ?>

                                        </span>
                                    </td>
                                    <?php $__currentLoopData = \App\Models\User::$allPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <td class="border p-3 text-center">
                                            <?php if($user->can($key)): ?>
                                                <span class="text-green-600 text-lg" title="Punya akses">✓</span>
                                            <?php else: ?>
                                                <span class="text-gray-300 text-lg" title="Tidak punya akses">—</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <td class="border p-3 text-center space-x-1">
                                        <a href="<?php echo e(route('inventory.superuser.users.edit', $user)); ?>"
                                           class="bg-yellow-500 text-white px-2 py-1 rounded text-xs hover:bg-yellow-600">Edit</a>
                                        <?php if(auth()->id() !== $user->id): ?>
                                            <form method="POST" action="<?php echo e(route('inventory.superuser.users.destroy', $user)); ?>" class="inline">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button type="submit"
                                                        class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600"
                                                        onclick="return confirm('Hapus user <?php echo e($user->name); ?>?')">Hapus</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="<?php echo e(4 + count(\App\Models\User::$allPermissions)); ?>" class="border p-3 text-center text-gray-500">
                                        Belum ada user
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4"><?php echo e($users->links()); ?></div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/superuser/users/index.blade.php ENDPATH**/ ?>
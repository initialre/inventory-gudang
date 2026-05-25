<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-1">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h1 class="text-2xl font-bold mb-1">Profile</h1>
                        <p class="text-sm text-gray-500 mb-6">Informasi akun pengguna.</p>

                        <div class="space-y-3">
                            <div>
                                <div class="text-xs uppercase text-gray-500">Nama</div>
                                <div class="font-semibold text-gray-900"><?php echo e($user->name); ?></div>
                            </div>
                            <div>
                                <div class="text-xs uppercase text-gray-500">Email</div>
                                <div class="font-semibold text-gray-900"><?php echo e($user->email); ?></div>
                            </div>
                            <div>
                                <div class="text-xs uppercase text-gray-500">Role</div>
                                <div class="font-semibold text-gray-900"><?php echo e($user->roleLabel()); ?></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <?php echo $__env->make('profile.partials.update-password-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/profile/edit.blade.php ENDPATH**/ ?>
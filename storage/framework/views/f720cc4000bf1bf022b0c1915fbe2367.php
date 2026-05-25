<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Edit User: <?php echo e($user->name); ?></h1>

                <form method="POST" action="<?php echo e(route('inventory.superuser.users.update', $user)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama *</label>
                        <input type="text" name="name"
                               class="shadow appearance-none border rounded w-full py-2 px-3 <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('name', $user->name)); ?>" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Email *</label>
                        <input type="email" name="email"
                               class="shadow appearance-none border rounded w-full py-2 px-3 <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('email', $user->email)); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Label / Role</label>
                        <input type="text" name="role"
                               class="shadow appearance-none border rounded w-full py-2 px-3"
                               value="<?php echo e(old('role', $user->role)); ?>"
                               placeholder="Contoh: Staff Gudang, Admin, Cost Control...">
                        <p class="text-xs text-gray-500 mt-1">Label bebas, dipakai untuk identifikasi saja</p>
                        <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Password Baru <span class="font-normal text-gray-500">(kosongkan jika tidak ganti)</span></label>
                        <input type="password" name="password"
                               class="shadow appearance-none border rounded w-full py-2 px-3 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="Kosongkan untuk tidak ganti">
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                               class="shadow appearance-none border rounded w-full py-2 px-3">
                    </div>

                    
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-3">Hak Akses</label>

                        
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="text-xs text-gray-500 self-center">Preset:</span>
                            <button type="button" onclick="applyPreset('staff_gudang')"
                                    class="text-xs px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200">Staff Gudang</button>
                            <button type="button" onclick="applyPreset('admin')"
                                    class="text-xs px-3 py-1 bg-purple-100 text-purple-700 rounded hover:bg-purple-200">Admin</button>
                            <button type="button" onclick="applyPreset('cost_control')"
                                    class="text-xs px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200">Cost Control</button>
                            <button type="button" onclick="applyPreset('super_user')"
                                    class="text-xs px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200">Super User</button>
                        </div>

                        <div class="border rounded divide-y">
                            <?php $__currentLoopData = \App\Models\User::$allPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $checked = old("permissions.$key") !== null
                                        ? old("permissions.$key")
                                        : ($user->can($key) ? true : false);
                                ?>
                                <label class="flex items-center gap-3 px-4 py-3 cursor-pointer hover:bg-gray-50">
                                    <input type="checkbox"
                                           name="permissions[<?php echo e($key); ?>]"
                                           value="1"
                                           class="perm-checkbox w-4 h-4 accent-blue-600"
                                           data-key="<?php echo e($key); ?>"
                                           <?php echo e($checked ? 'checked' : ''); ?>>
                                    <span class="text-sm text-gray-800"><?php echo e($label); ?></span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="<?php echo e(route('inventory.superuser.users')); ?>"
                           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        <button type="submit"
                                class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const presets = {
    staff_gudang:  { input_stock: true,  edit_barang: true,  delete_barang: true,  approve_stock_once: false, approve_stock_repeat: false, view_reports: true,  manage_users: false },
    admin:         { input_stock: true,  edit_barang: true,  delete_barang: false, approve_stock_once: true,  approve_stock_repeat: false, view_reports: true,  manage_users: false },
    cost_control:  { input_stock: false, edit_barang: false, delete_barang: false, approve_stock_once: false, approve_stock_repeat: false, view_reports: true,  manage_users: false },
    super_user:    { input_stock: true,  edit_barang: true,  delete_barang: true,  approve_stock_once: false, approve_stock_repeat: true,  view_reports: true,  manage_users: true  },
};

function applyPreset(name) {
    const perm = presets[name];
    document.querySelectorAll('.perm-checkbox').forEach(cb => {
        cb.checked = !!perm[cb.dataset.key];
    });
    const roleLabels = { staff_gudang: 'staff_gudang', admin: 'admin', cost_control: 'cost_control', super_user: 'super_user' };
    document.querySelector('input[name="role"]').value = roleLabels[name] || name;
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/superuser/users/edit.blade.php ENDPATH**/ ?>
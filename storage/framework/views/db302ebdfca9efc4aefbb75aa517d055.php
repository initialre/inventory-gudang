<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6"><?php echo e($quickMode ? 'Quick Input Keluar' : 'Catat Stock Keluar'); ?></h1>

                <?php if(session('success')): ?>
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('inventory.stock-keluars.store')); ?>" id="form-keluar">
                    <?php echo csrf_field(); ?>

                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Barang</label>

                        <?php if($quickMode && $barang): ?>
                            <div class="p-3 bg-gray-100 rounded border">
                                <strong><?php echo e($barang->name); ?></strong> &mdash; <?php echo e($barang->unit); ?>

                                <input type="hidden" name="existing_barang_id" value="<?php echo e($barang->id); ?>">
                                <?php if($barang->supplier): ?>
                                    <p class="text-sm text-gray-600 mt-1">Supplier: <?php echo e($barang->supplier->name); ?></p>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Stock tersedia: <?php echo e($barang->current_stock); ?></p>
                        <?php else: ?>
                            <select name="existing_barang_id" id="barang_select"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?php $__errorArgs = ['existing_barang_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                required>
                                <option value="">-- Pilih Barang --</option>
                                <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($b->id); ?>"><?php echo e($b->name); ?> (stok: <?php echo e($b->current_stock); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['existing_barang_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php endif; ?>
                    </div>

                    
                    <div id="barang-info" class="hidden mb-4 p-3 bg-blue-50 rounded border border-blue-200 text-sm">
                        <div class="flex gap-6">
                            <p><span class="text-gray-500">Departemen:</span> <strong id="info-dept">-</strong></p>
                            <p><span class="text-gray-500">Total stok:</span> <strong id="info-stock">0</strong></p>
                        </div>
                    </div>

                    
                    <div id="batch-section" class="hidden mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-gray-700 text-sm font-bold">Batch Expired Tersedia</label>
                            <span id="batch-count-label" class="text-xs text-blue-600 font-semibold bg-blue-100 px-2 py-0.5 rounded-full"></span>
                        </div>

                        <div id="batch-list" class="border rounded divide-y overflow-hidden"></div>

                        <?php $__errorArgs = ['batch_ids'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-red-600 text-sm font-medium">⚠ <?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        
                        <div id="batch-summary" class="hidden mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Total qty dari batch dipilih:</span>
                                <strong id="batch-total-qty" class="text-lg">0</strong>
                            </div>
                            <p id="batch-warning" class="hidden mt-1 text-red-600 text-xs font-semibold"></p>
                        </div>
                    </div>

                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Qty Keluar *</label>
                        <input type="number" name="quantity_out" id="quantity_out"
                            min="1"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?php $__errorArgs = ['quantity_out'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            value="<?php echo e(old('quantity_out')); ?>" required>
                        <p class="text-xs text-gray-500 mt-1" id="qty-hint">Stok tersedia: <span id="available-stock">0</span></p>
                        <?php $__errorArgs = ['quantity_out'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tujuan Keluar *</label>
                        <input type="text" name="purpose" id="purpose"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            value="<?php echo e(old('purpose')); ?>"
                            placeholder="Departemen / Tujuan keluar"
                            required maxlength="100">
                        <p class="text-xs text-gray-500 mt-1">Otomatis diisi dari departemen barang, dapat diubah</p>
                        <?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Keluar</label>
                        <input type="date" name="out_date"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?php $__errorArgs = ['out_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            value="<?php echo e(old('out_date', today()->format('Y-m-d'))); ?>">
                        <?php $__errorArgs = ['out_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                        <textarea name="notes" rows="3"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?php echo e(old('notes')); ?></textarea>
                    </div>

                    
                    <div class="flex items-center justify-between">
                        <a href="<?php echo e(route('inventory.stock-keluars.index')); ?>"
                            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        <div class="space-x-2">
                            <button type="submit" name="action" value="save"
                                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan</button>
                            <button type="submit" name="action" value="save_new"
                                class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Simpan + Baru</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
// ============================================================
// State
// ============================================================
let allBatches   = [];   // data batch dari API
let isMultiBatch = false; // apakah barang punya >1 tgl expired

// ============================================================
// Event: pilih barang dari dropdown
// ============================================================
const barangSelect = document.getElementById('barang_select');
if (barangSelect) {
    barangSelect.addEventListener('change', function () {
        loadBarang(this.value);
    });
}

// Jika quickMode: langsung load saat halaman dibuka
<?php if($quickMode && $barang): ?>
loadBarang(<?php echo e($barang->id); ?>);
<?php endif; ?>

// ============================================================
// loadBarang: fetch batches dari API
// ============================================================
function loadBarang(barangId) {
    const batchSection    = document.getElementById('batch-section');
    const barangInfo      = document.getElementById('barang-info');
    const availableStockEl = document.getElementById('available-stock');
    const purposeInput    = document.getElementById('purpose');
    const qtyInput        = document.getElementById('quantity_out');

    // Reset
    resetBatchSection();
    barangInfo.classList.add('hidden');
    batchSection.classList.add('hidden');
    if (availableStockEl) availableStockEl.textContent = '0';

    if (!barangId) return;

    fetch(`/inventory/barang/${barangId}/batches`)
        .then(r => r.json())
        .then(data => {
            allBatches = data.batches || [];

            // Tampilkan info
            document.getElementById('info-dept').textContent  = data.department || '-';
            document.getElementById('info-stock').textContent = data.current_stock;
            if (availableStockEl) availableStockEl.textContent = data.current_stock;
            barangInfo.classList.remove('hidden');

            // Auto-fill tujuan keluar dari departemen
            if (data.department && purposeInput && !purposeInput.value) {
                purposeInput.value = data.department;
            } else if (data.department && purposeInput) {
                // selalu update saat ganti barang
                purposeInput.value = data.department;
            }

            // Tentukan unique expiry dates
            const uniqueExpiries = [...new Set(allBatches.map(b => b.expiry_date))];
            isMultiBatch = uniqueExpiries.length > 1;

            if (allBatches.length > 0) {
                renderBatchList(allBatches, isMultiBatch);
                batchSection.classList.remove('hidden');

                const countLabel = document.getElementById('batch-count-label');
                if (isMultiBatch) {
                    countLabel.textContent = `${uniqueExpiries.length} tanggal expired berbeda`;
                    countLabel.className = 'text-xs text-orange-700 font-semibold bg-orange-100 px-2 py-0.5 rounded-full';
                } else {
                    countLabel.textContent = `1 batch`;
                    countLabel.className = 'text-xs text-blue-600 font-semibold bg-blue-100 px-2 py-0.5 rounded-full';
                }
            }
        })
        .catch(() => {
            batchSection.classList.add('hidden');
        });
}

// ============================================================
// renderBatchList
// ============================================================
function renderBatchList(batches, multiMode) {
    const batchList = document.getElementById('batch-list');
    let html = '';

    batches.forEach((batch, idx) => {
        const inputType = multiMode ? 'checkbox' : 'radio';
        const inputName = multiMode ? `batch_ids[${idx}]` : `batch_ids[${idx}]`;
        const checked   = idx === 0 ? 'checked' : '';
        const expiryLabel = batch.expiry_label || batch.expiry_date || 'Tanpa Expired';

        // Warna badge stok
        const lowStock = batch.available <= 5;
        const stockBadgeClass = lowStock
            ? 'bg-red-100 text-red-700'
            : 'bg-green-100 text-green-700';

        html += `
        <label class="flex items-center gap-3 p-3 cursor-pointer hover:bg-gray-50 transition-colors batch-row"
               data-batch-id="${batch.id}" data-available="${batch.available}">
            <input type="${inputType}" name="${inputName}" value="${batch.id}"
                   ${checked}
                   class="batch-checkbox w-4 h-4 accent-blue-600"
                   onchange="onBatchToggle()"
                   ${!multiMode ? 'data-radio="1"' : ''}>
            <div class="flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-medium text-sm">Exp: ${expiryLabel}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full ${stockBadgeClass}">
                        Stok tersedia: ${batch.available} / ${batch.quantity}
                    </span>
                </div>
            </div>
            ${multiMode ? `
            <div class="flex items-center gap-1 shrink-0">
                <label class="text-xs text-gray-500">Qty:</label>
                <input type="number"
                       name="batch_quantities[${idx}]"
                       class="batch-qty-input w-20 border rounded px-2 py-1 text-sm text-center"
                       min="1" max="${batch.available}"
                       value="${batch.available}"
                       oninput="onBatchQtyChange()"
                       onclick="event.stopPropagation()">
            </div>
            ` : ''}
        </label>`;
    });

    batchList.innerHTML = html;

    // Mode single expired / tanpa expired: qty boleh memakai total batch yang tersedia.
    if (!multiMode) {
        const totalAvailable = batches.reduce((total, batch) => total + (parseInt(batch.available) || 0), 0);
        updateSingleBatchQtyHint(totalAvailable);
        document.getElementById('quantity_out').max = totalAvailable;
    } else {
        // Multi mode: semua unchecked default, user contreng sendiri
        batchList.querySelectorAll('.batch-checkbox').forEach(cb => cb.checked = false);
        hideBatchSummary();
    }
}

// ============================================================
// onBatchToggle / onBatchQtyChange: kalkulasi total qty multi-batch
// ============================================================
function onBatchToggle() {
    if (!isMultiBatch) return;
    recalcMultiBatch();
}

function onBatchQtyChange() {
    if (!isMultiBatch) return;
    recalcMultiBatch();
}

function recalcMultiBatch() {
    const rows     = document.querySelectorAll('.batch-row');
    let total      = 0;
    let totalAvail = 0;
    let hasChecked = false;

    rows.forEach(row => {
        const cb    = row.querySelector('.batch-checkbox');
        const qtyEl = row.querySelector('.batch-qty-input');
        const avail = parseInt(row.dataset.available) || 0;
        totalAvail += avail;

        if (cb && cb.checked) {
            hasChecked = true;
            const qty = qtyEl ? (parseInt(qtyEl.value) || 0) : avail;
            total += qty;

            // Pastikan qty per batch tidak melebihi available
            if (qtyEl && parseInt(qtyEl.value) > avail) {
                total = total - qty + avail;
                qtyEl.value = avail;
            }
        }
    });

    // Sync ke qty_out
    document.getElementById('quantity_out').value = total;
    document.getElementById('available-stock').textContent = totalAvail;

    if (hasChecked) {
        document.getElementById('batch-summary').classList.remove('hidden');
        document.getElementById('batch-total-qty').textContent = total;

        const warning = document.getElementById('batch-warning');
        if (total > totalAvail) {
            warning.textContent = `⚠ Total qty (${total}) melebihi total stok tersedia (${totalAvail})!`;
            warning.classList.remove('hidden');
        } else {
            warning.classList.add('hidden');
        }
    } else {
        hideBatchSummary();
    }
}

function hideBatchSummary() {
    document.getElementById('batch-summary')?.classList.add('hidden');
    document.getElementById('batch-total-qty').textContent = '0';
    document.getElementById('batch-warning')?.classList.add('hidden');
}

function updateSingleBatchQtyHint(available) {
    document.getElementById('available-stock').textContent = available;
}

// ============================================================
// Reset
// ============================================================
function resetBatchSection() {
    allBatches   = [];
    isMultiBatch = false;
    document.getElementById('batch-list').innerHTML = '';
    hideBatchSummary();
    document.getElementById('info-dept').textContent  = '-';
    document.getElementById('info-stock').textContent = '0';
    document.getElementById('available-stock').textContent = '0';
    document.getElementById('quantity_out').value = '';
    document.getElementById('quantity_out').max   = '';
    document.getElementById('purpose').value = '';
}

// ============================================================
// Submit guard: validasi sebelum submit
// ============================================================
document.getElementById('form-keluar').addEventListener('submit', function (e) {
    if (!isMultiBatch) return; // mode single, skip

    const checkedBatches = document.querySelectorAll('.batch-checkbox:checked');
    if (checkedBatches.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 batch untuk dikeluarkan.');
        return;
    }

    const warning = document.getElementById('batch-warning');
    if (warning && !warning.classList.contains('hidden')) {
        e.preventDefault();
        alert('Total qty melebihi stok tersedia. Sesuaikan qty per batch.');
        return;
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\inven2\resources\views/inventory/stock-keluars/create.blade.php ENDPATH**/ ?>
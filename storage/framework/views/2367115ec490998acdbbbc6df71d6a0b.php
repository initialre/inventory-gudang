<?php
    $pending = collect($pending ?? [])->except('_original_status');

    $formatValue = function ($value, string $type = 'text') {
        if ($value === null || $value === '') {
            return '-';
        }

        return match ($type) {
            'date' => \Carbon\Carbon::parse($value)->format('d/m/Y'),
            'number' => number_format((float) $value),
            'currency' => 'Rp ' . number_format((float) $value, 0, ',', '.'),
            default => (string) $value,
        };
    };

    $normalizeValue = function ($value, string $type = 'text') {
        if ($value instanceof \Carbon\CarbonInterface) {
            return $type === 'date' ? $value->format('Y-m-d') : (string) $value;
        }

        if ($value === null || $value === '') {
            return null;
        }

        return match ($type) {
            'number', 'currency' => (string) (float) $value,
            default => (string) $value,
        };
    };

    $changes = collect($fields ?? [])
        ->filter(fn ($field, $key) => $pending->has($key))
        ->map(function ($field, $key) use ($model, $pending, $formatValue, $normalizeValue) {
            $type = $field['type'] ?? 'text';
            $oldValue = data_get($model, $key);
            $newValue = $pending->get($key);

            if ($normalizeValue($oldValue, $type) === $normalizeValue($newValue, $type)) {
                return null;
            }

            return [
                'label' => $field['label'] ?? $key,
                'old' => $formatValue($oldValue, $type),
                'new' => $formatValue($newValue, $type),
            ];
        })
        ->filter()
        ->values();
?>

<?php if($changes->isNotEmpty()): ?>
    <div class="mt-2 space-y-1 text-xs text-gray-700">
        <?php $__currentLoopData = $changes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $change): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <span class="font-semibold"><?php echo e($change['label']); ?>:</span>
                <span><?php echo e($change['old']); ?></span>
                <span class="text-gray-500">-&gt;</span>
                <span class="font-semibold text-orange-700"><?php echo e($change['new']); ?></span>
                <span class="text-orange-600">(edited)</span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\inven2\resources\views/inventory/partials/pending-changes.blade.php ENDPATH**/ ?>
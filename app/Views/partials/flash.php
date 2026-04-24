<?php
$success = flash('success');
$error = flash('error');
?>
<?php if ($success || $error): ?>
<div class="max-w-7xl mx-auto px-4 mt-4 space-y-2">
    <?php if ($success): ?>
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm flex items-start gap-3">
            <span class="font-semibold">Sukses:</span>
            <span class="flex-1"><?= e($success) ?></span>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="rounded-lg border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3 text-sm flex items-start gap-3">
            <span class="font-semibold">Error:</span>
            <span class="flex-1"><?= e($error) ?></span>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

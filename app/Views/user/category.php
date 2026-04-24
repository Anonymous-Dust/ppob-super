<?php
use App\Models\Product;
$labels = ['pulsa'=>'Pulsa','data'=>'Paket Data','pln'=>'Token PLN','ewallet'=>'E-Wallet','pdam'=>'PDAM','bpjs'=>'BPJS','game'=>'Voucher Game'];
$byOp = [];
foreach ($products as $p) { $byOp[$p['operator']][] = $p; }
?>
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold"><?= e($labels[$category] ?? $category) ?></h2>
    <a href="<?= url('/catalog') ?>" class="text-sm text-indigo-600 font-medium">&larr; Kembali ke kategori</a>
</div>

<?php if (!$byOp): ?>
    <div class="mt-10 bg-white rounded-2xl p-12 text-center border border-slate-200">
        <div class="text-5xl opacity-30">📦</div>
        <p class="text-slate-500 mt-3">Belum ada produk untuk kategori ini.</p>
    </div>
<?php endif; ?>

<?php foreach ($byOp as $op => $items): ?>
    <section class="mt-8">
        <div class="flex items-center gap-3 mb-3">
            <h3 class="text-lg font-bold"><?= e($op) ?></h3>
            <span class="text-xs text-slate-500"><?= count($items) ?> produk</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
            <?php foreach ($items as $p): $price = Product::priceFor($p, $role); ?>
                <a href="<?= url('/buy/' . $p['code']) ?>" class="bg-white rounded-xl border border-slate-200 hover:border-indigo-500 hover:shadow p-4 transition">
                    <div class="text-xs font-mono text-slate-500"><?= e($p['code']) ?></div>
                    <div class="font-semibold mt-1 leading-tight"><?= e($p['name']) ?></div>
                    <div class="mt-3 text-indigo-600 font-bold"><?= rupiah($price) ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>

<?php
$isEdit = $product !== null;
$action = $isEdit ? url('/admin/products/' . $product['id'] . '/edit') : url('/admin/products/create');
$cats = ['pulsa', 'data', 'pln', 'ewallet', 'pdam', 'bpjs', 'game'];
?>
<div class="max-w-3xl">
    <a href="<?= url('/admin/products') ?>" class="text-sm text-rose-600 font-medium">&larr; Kembali</a>
    <div class="mt-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <h3 class="font-bold text-xl"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk' ?></h3>
        <form method="POST" action="<?= e($action) ?>" class="mt-6 space-y-4">
            <?= csrf_field() ?>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode</label>
                    <input name="code" value="<?= e($product['code'] ?? '') ?>" required <?= $isEdit ? 'readonly' : '' ?> class="w-full px-4 py-2.5 rounded-lg border border-slate-300 <?= $isEdit ? 'bg-slate-50' : '' ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Operator</label>
                    <input name="operator" value="<?= e($product['operator'] ?? '') ?>" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                <input name="name" value="<?= e($product['name'] ?? '') ?>" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                <select name="category" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
                    <?php foreach ($cats as $c): ?>
                        <option value="<?= $c ?>" <?= ($product['category'] ?? '') === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Modal</label>
                    <input type="number" name="price" min="0" value="<?= e((string) ($product['price'] ?? '')) ?>" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Reseller</label>
                    <input type="number" name="reseller_price" min="0" value="<?= e((string) ($product['reseller_price'] ?? '')) ?>" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Customer</label>
                    <input type="number" name="customer_price" min="0" value="<?= e((string) ($product['customer_price'] ?? '')) ?>" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-lg border border-slate-300"><?= e($product['description'] ?? '') ?></textarea>
            </div>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" <?= (int) ($product['is_active'] ?? 1) === 1 ? 'checked' : '' ?>> Aktifkan produk</label>
            <button class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-6 py-2.5 rounded-lg">Simpan</button>
        </form>
    </div>
</div>

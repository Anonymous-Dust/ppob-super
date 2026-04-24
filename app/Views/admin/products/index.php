<div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <h3 class="font-bold">Semua Produk</h3>
            <form method="GET">
                <select name="category" onchange="this.form.submit()" class="text-sm border border-slate-300 rounded-lg px-3 py-1.5">
                    <option value="">Semua kategori</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c) ?>" <?= $selectedCategory === $c ? 'selected' : '' ?>><?= e(ucfirst($c)) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        <a href="<?= url('/admin/products/create') ?>" class="bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium px-4 py-2 rounded-lg">+ Produk Baru</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Kode</th>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Kategori</th>
                    <th class="px-6 py-3 text-left">Operator</th>
                    <th class="px-6 py-3 text-right">Modal</th>
                    <th class="px-6 py-3 text-right">Reseller</th>
                    <th class="px-6 py-3 text-right">Customer</th>
                    <th class="px-6 py-3 text-center">Aktif</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($products as $p): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-mono"><?= e($p['code']) ?></td>
                        <td class="px-6 py-3"><?= e($p['name']) ?></td>
                        <td class="px-6 py-3 capitalize"><?= e($p['category']) ?></td>
                        <td class="px-6 py-3"><?= e($p['operator']) ?></td>
                        <td class="px-6 py-3 text-right text-slate-500"><?= rupiah((int) $p['price']) ?></td>
                        <td class="px-6 py-3 text-right"><?= rupiah((int) $p['reseller_price']) ?></td>
                        <td class="px-6 py-3 text-right font-semibold"><?= rupiah((int) $p['customer_price']) ?></td>
                        <td class="px-6 py-3 text-center">
                            <?php if ((int) $p['is_active']): ?>
                                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                            <?php else: ?>
                                <span class="inline-block w-2 h-2 rounded-full bg-slate-400"></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3 text-center whitespace-nowrap">
                            <a href="<?= url('/admin/products/' . $p['id'] . '/edit') ?>" class="text-indigo-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="<?= url('/admin/products/' . $p['id'] . '/delete') ?>" class="inline ml-2">
                                <?= csrf_field() ?>
                                <button onclick="return confirm('Hapus produk <?= e($p['code']) ?>?')" class="text-rose-600 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

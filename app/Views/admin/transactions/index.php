<?php
$statusBadge = function (string $status): string {
    return match ($status) {
        'success' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Sukses</span>',
        'pending' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Pending</span>',
        'failed' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">Gagal</span>',
        default => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">' . e($status) . '</span>',
    };
};
?>
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h3 class="font-bold">Semua Transaksi</h3>
        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="text-sm border border-slate-300 rounded-lg px-3 py-1.5">
                <option value="">Semua status</option>
                <?php foreach (['success', 'pending', 'failed'] as $s): ?>
                    <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Ref</th>
                    <th class="px-6 py-3 text-left">User</th>
                    <th class="px-6 py-3 text-left">Produk</th>
                    <th class="px-6 py-3 text-left">Tujuan</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-left">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($transactions as $t): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-mono"><a href="<?= url('/admin/transactions/' . $t['id']) ?>" class="text-rose-600 hover:underline"><?= e($t['ref']) ?></a></td>
                        <td class="px-6 py-3"><?= e($t['username']) ?></td>
                        <td class="px-6 py-3"><?= e($t['product_name']) ?></td>
                        <td class="px-6 py-3"><?= e($t['target']) ?></td>
                        <td class="px-6 py-3 text-right font-semibold"><?= rupiah((int) $t['price']) ?></td>
                        <td class="px-6 py-3 text-center"><?= $statusBadge($t['status']) ?></td>
                        <td class="px-6 py-3 text-slate-500"><?= e($t['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

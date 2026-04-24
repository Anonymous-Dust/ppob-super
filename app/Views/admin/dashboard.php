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
<div class="grid md:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5"><div class="text-xs uppercase text-slate-500">Total User</div><div class="text-2xl font-bold mt-1"><?= e((string) $userCount) ?></div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5"><div class="text-xs uppercase text-slate-500">Produk Aktif</div><div class="text-2xl font-bold mt-1"><?= e((string) $totalProducts) ?></div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5"><div class="text-xs uppercase text-slate-500">TRX Sukses Hari Ini</div><div class="text-2xl font-bold mt-1 text-emerald-600"><?= e((string) ($txStats['success'] ?? 0)) ?></div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5"><div class="text-xs uppercase text-slate-500">Omzet Hari Ini</div><div class="text-2xl font-bold mt-1 text-indigo-600"><?= rupiah((int) ($txStats['revenue'] ?? 0)) ?></div></div>
</div>

<div class="grid md:grid-cols-3 gap-4 mt-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5"><div class="text-xs uppercase text-slate-500">TRX Pending</div><div class="text-xl font-bold mt-1 text-amber-600"><?= e((string) ($txStats['pending'] ?? 0)) ?></div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5"><div class="text-xs uppercase text-slate-500">TRX Gagal</div><div class="text-xl font-bold mt-1 text-rose-600"><?= e((string) ($txStats['failed'] ?? 0)) ?></div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5"><div class="text-xs uppercase text-slate-500">Deposit Pending</div><div class="text-xl font-bold mt-1 text-rose-600"><?= e((string) $pendingDeposits) ?></div></div>
</div>

<div class="mt-8 bg-white rounded-2xl border border-slate-200 shadow-sm">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
        <h3 class="font-bold">Transaksi Terbaru</h3>
        <a href="<?= url('/admin/transactions') ?>" class="text-sm text-rose-600 font-medium">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Ref</th>
                    <th class="px-6 py-3 text-left">User</th>
                    <th class="px-6 py-3 text-left">Produk</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-left">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!$recentTx): ?>
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada transaksi.</td></tr>
                <?php endif; ?>
                <?php foreach ($recentTx as $t): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-mono"><a href="<?= url('/admin/transactions/' . $t['id']) ?>" class="text-rose-600 hover:underline"><?= e($t['ref']) ?></a></td>
                        <td class="px-6 py-3"><?= e($t['username'] ?? '') ?></td>
                        <td class="px-6 py-3"><?= e($t['product_name']) ?></td>
                        <td class="px-6 py-3 text-right font-semibold"><?= rupiah((int) $t['price']) ?></td>
                        <td class="px-6 py-3 text-center"><?= $statusBadge($t['status']) ?></td>
                        <td class="px-6 py-3 text-slate-500"><?= e($t['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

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
<div class="grid md:grid-cols-3 gap-5">
    <div class="md:col-span-2 bg-gradient-to-br from-indigo-600 to-purple-700 text-white rounded-2xl p-6 shadow-sm">
        <div class="text-xs uppercase tracking-widest opacity-80">Saldo Anda</div>
        <div class="text-4xl font-extrabold mt-2"><?= rupiah((int) $user['balance']) ?></div>
        <div class="mt-4 flex gap-2">
            <a href="<?= url('/deposit') ?>" class="bg-white/20 hover:bg-white/30 backdrop-blur px-4 py-2 rounded-lg text-sm font-semibold">+ Topup Saldo</a>
            <a href="<?= url('/catalog') ?>" class="bg-white text-indigo-700 hover:bg-slate-100 px-4 py-2 rounded-lg text-sm font-semibold">Beli Produk</a>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="text-xs uppercase tracking-widest text-slate-500">Role</div>
        <div class="text-2xl font-bold mt-2 capitalize"><?= e($user['role']) ?></div>
        <p class="text-sm text-slate-500 mt-1"><?= $user['role'] === 'reseller' ? 'Harga khusus reseller aktif.' : ($user['role'] === 'admin' ? 'Akses admin panel.' : 'Harga standar customer.') ?></p>
        <a href="<?= url('/profile') ?>" class="mt-4 inline-block text-sm font-medium text-indigo-600">Kelola profil &rarr;</a>
    </div>
</div>

<div class="grid md:grid-cols-4 gap-4 mt-6">
    <?php
    $quick = [
        ['pulsa', 'Pulsa', 'bg-indigo-500'],
        ['data', 'Paket Data', 'bg-sky-500'],
        ['pln', 'Token PLN', 'bg-amber-500'],
        ['ewallet', 'E-Wallet', 'bg-emerald-500'],
        ['pdam', 'PDAM', 'bg-cyan-500'],
        ['bpjs', 'BPJS', 'bg-teal-500'],
        ['game', 'Game', 'bg-rose-500'],
    ];
    foreach ($quick as [$key, $label, $bg]): ?>
        <a href="<?= url('/catalog/' . $key) ?>" class="bg-white border border-slate-200 rounded-xl p-5 hover:shadow transition flex items-center gap-3">
            <span class="<?= $bg ?> w-10 h-10 rounded-lg text-white flex items-center justify-center text-lg font-bold"><?= strtoupper(substr($label, 0, 1)) ?></span>
            <div>
                <div class="font-semibold"><?= e($label) ?></div>
                <div class="text-xs text-slate-500">Beli sekarang</div>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<div class="mt-8 bg-white rounded-2xl shadow-sm border border-slate-200">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
        <h3 class="font-bold">Transaksi Terbaru</h3>
        <a href="<?= url('/history') ?>" class="text-sm text-indigo-600 font-medium">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Ref</th>
                    <th class="px-6 py-3 text-left">Produk</th>
                    <th class="px-6 py-3 text-left">Tujuan</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-left">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!$transactions): ?>
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada transaksi.</td></tr>
                <?php endif; ?>
                <?php foreach ($transactions as $t): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-mono"><a href="<?= url('/transaction/' . $t['ref']) ?>" class="text-indigo-600 hover:underline"><?= e($t['ref']) ?></a></td>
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

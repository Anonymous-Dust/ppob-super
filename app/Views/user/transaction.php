<?php
$badge = match ($transaction['status']) {
    'success' => ['bg-emerald-50', 'text-emerald-700', 'border-emerald-200', 'Transaksi Sukses'],
    'pending' => ['bg-amber-50', 'text-amber-700', 'border-amber-200', 'Menunggu Proses'],
    'failed' => ['bg-rose-50', 'text-rose-700', 'border-rose-200', 'Transaksi Gagal (saldo dikembalikan)'],
    default => ['bg-slate-50', 'text-slate-700', 'border-slate-200', ucfirst($transaction['status'])],
};
?>
<div class="max-w-2xl mx-auto">
    <a href="<?= url('/history') ?>" class="text-sm text-indigo-600 font-medium">&larr; Kembali ke riwayat</a>
    <div class="mt-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <div class="text-xs text-slate-500 uppercase">Referensi</div>
                <div class="font-mono text-lg font-bold"><?= e($transaction['ref']) ?></div>
            </div>
            <div class="<?= $badge[0] ?> <?= $badge[1] ?> border <?= $badge[2] ?> px-3 py-1.5 rounded-full text-sm font-semibold"><?= $badge[3] ?></div>
        </div>

        <dl class="mt-5 grid grid-cols-2 gap-y-3 gap-x-4 text-sm">
            <dt class="text-slate-500">Produk</dt><dd class="font-semibold text-right"><?= e($transaction['product_name']) ?></dd>
            <dt class="text-slate-500">Kode</dt><dd class="text-right font-mono"><?= e($transaction['product_code']) ?></dd>
            <dt class="text-slate-500">Kategori</dt><dd class="text-right capitalize"><?= e($transaction['category']) ?></dd>
            <dt class="text-slate-500">Tujuan</dt><dd class="text-right"><?= e($transaction['target']) ?></dd>
            <dt class="text-slate-500">Harga</dt><dd class="text-right font-bold text-indigo-600"><?= rupiah((int) $transaction['price']) ?></dd>
            <?php if ($transaction['sn']): ?>
            <dt class="text-slate-500">Serial / Token</dt><dd class="text-right font-mono break-all"><?= e($transaction['sn']) ?></dd>
            <?php endif; ?>
            <?php if ($transaction['provider_ref']): ?>
            <dt class="text-slate-500">Ref Provider</dt><dd class="text-right font-mono"><?= e($transaction['provider_ref']) ?></dd>
            <?php endif; ?>
            <?php if ($transaction['message']): ?>
            <dt class="text-slate-500">Pesan</dt><dd class="text-right"><?= e($transaction['message']) ?></dd>
            <?php endif; ?>
            <dt class="text-slate-500">Waktu dibuat</dt><dd class="text-right"><?= e($transaction['created_at']) ?></dd>
            <dt class="text-slate-500">Update terakhir</dt><dd class="text-right"><?= e($transaction['updated_at']) ?></dd>
        </dl>

        <div class="mt-6 flex gap-2 print:hidden">
            <button onclick="window.print()" class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-sm font-medium">Cetak Struk</button>
            <a href="<?= url('/catalog') ?>" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-sm font-medium">Transaksi Lagi</a>
        </div>
    </div>
</div>

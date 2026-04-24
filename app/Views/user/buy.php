<?php
$targetLabels = [
    'pulsa' => 'Nomor HP tujuan',
    'data' => 'Nomor HP tujuan',
    'pln' => 'Nomor Meter / ID Pelanggan',
    'ewallet' => 'Nomor HP terdaftar e-wallet',
    'pdam' => 'ID Pelanggan PDAM',
    'bpjs' => 'Nomor Virtual Account / NIK',
    'game' => 'User ID (Server ID bila ada)',
];
$hint = $targetLabels[$product['category']] ?? 'ID tujuan';
?>
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="text-xs text-slate-500 font-mono"><?= e($product['code']) ?></div>
        <h2 class="text-2xl font-bold mt-1"><?= e($product['name']) ?></h2>
        <p class="text-slate-500 mt-1 text-sm">Kategori: <span class="capitalize font-medium text-slate-700"><?= e($product['category']) ?></span> &middot; <?= e($product['operator']) ?></p>

        <div class="mt-6 bg-indigo-50 text-indigo-700 rounded-xl px-5 py-4 flex items-center justify-between">
            <span class="text-sm font-medium">Harga</span>
            <span class="text-2xl font-extrabold"><?= rupiah((int) $price) ?></span>
        </div>

        <form method="POST" action="<?= url('/buy/' . $product['code']) ?>" class="mt-6 space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1"><?= e($hint) ?></label>
                <input name="target" required minlength="4" placeholder="<?= e($hint) ?>" class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
            </div>
            <button onclick="return confirm('Konfirmasi pembelian produk ini?')" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg text-lg">Bayar Sekarang</button>
            <p class="text-xs text-slate-500 text-center">Saldo akan didebet. Jika gagal, saldo akan dikembalikan otomatis.</p>
        </form>
    </div>
</div>

<?php
$meta = [
    'pulsa' => ['Pulsa', 'Pulsa reguler semua operator', 'from-indigo-500 to-indigo-700'],
    'data' => ['Paket Data', 'Internet kuota prabayar', 'from-sky-500 to-sky-700'],
    'pln' => ['Token PLN', 'Token listrik prabayar', 'from-amber-500 to-amber-700'],
    'ewallet' => ['E-Wallet', 'Isi saldo GoPay/OVO/DANA/ShopeePay', 'from-emerald-500 to-emerald-700'],
    'pdam' => ['PDAM', 'Bayar tagihan air bulanan', 'from-cyan-500 to-cyan-700'],
    'bpjs' => ['BPJS', 'BPJS Kesehatan & Ketenagakerjaan', 'from-teal-500 to-teal-700'],
    'game' => ['Voucher Game', 'ML, FF, PUBG, Steam, Genshin', 'from-rose-500 to-rose-700'],
];
?>
<h2 class="text-2xl font-bold">Pilih Kategori</h2>
<p class="text-slate-500 mt-1">Pilih salah satu kategori produk untuk melihat daftar produk yang tersedia.</p>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 mt-6">
    <?php foreach ($meta as $key => [$label, $desc, $grad]):
        $hasProduct = in_array($key, $categories, true);
    ?>
        <a href="<?= $hasProduct ? url('/catalog/' . $key) : '#' ?>" class="rounded-2xl p-6 bg-gradient-to-br <?= $grad ?> text-white shadow-sm block hover:scale-[1.02] transition <?= $hasProduct ? '' : 'opacity-50 pointer-events-none' ?>">
            <div class="text-lg font-bold"><?= e($label) ?></div>
            <p class="mt-1 text-sm opacity-90"><?= e($desc) ?></p>
            <?php if (!$hasProduct): ?>
                <div class="mt-3 text-xs inline-block bg-white/20 px-2 py-1 rounded">Belum tersedia</div>
            <?php else: ?>
                <div class="mt-3 text-sm font-semibold">Lihat produk &rarr;</div>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>

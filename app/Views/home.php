<?php
$catLabels = [
    'pulsa' => ['Pulsa', 'Isi ulang pulsa semua operator', 'from-indigo-500 to-indigo-700'],
    'data' => ['Paket Data', 'Internet kuota murah', 'from-sky-500 to-sky-700'],
    'pln' => ['Token PLN', 'Token listrik prabayar', 'from-amber-500 to-amber-700'],
    'ewallet' => ['E-Wallet', 'GoPay, OVO, DANA, ShopeePay', 'from-emerald-500 to-emerald-700'],
    'pdam' => ['PDAM', 'Bayar tagihan air', 'from-cyan-500 to-cyan-700'],
    'bpjs' => ['BPJS', 'Bayar iuran BPJS', 'from-teal-500 to-teal-700'],
    'game' => ['Voucher Game', 'ML, FF, PUBG, Steam', 'from-rose-500 to-rose-700'],
];
?>
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-700 text-white px-8 py-14 md:px-16 md:py-20 shadow-xl">
    <div class="max-w-3xl">
        <span class="inline-block text-xs uppercase tracking-widest bg-white/10 px-3 py-1 rounded-full font-semibold mb-4">Powered by PHP Native</span>
        <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">Aplikasi PPOB All-in-One untuk Era Digital</h1>
        <p class="mt-4 text-indigo-100 text-lg">Kelola pulsa, paket data, token listrik, e-wallet, tagihan PDAM/BPJS, dan voucher game dalam satu platform modern. Lengkap dengan API H2H, role reseller, dan dashboard admin.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="<?= url('/register') ?>" class="bg-white text-indigo-700 font-semibold px-6 py-3 rounded-xl hover:bg-slate-100">Mulai Gratis</a>
            <a href="<?= url('/login') ?>" class="border border-white/40 text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/10">Masuk</a>
        </div>
    </div>
    <div class="absolute right-0 bottom-0 opacity-20 text-[240px] leading-none font-black hidden md:block">₿₹</div>
</section>

<section class="mt-12">
    <h2 class="text-2xl font-bold mb-6">Kategori Produk</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php foreach ($catLabels as $key => [$label, $desc, $grad]): ?>
            <div class="rounded-2xl p-5 bg-gradient-to-br <?= $grad ?> text-white shadow hover:scale-[1.02] transition">
                <div class="text-xs font-semibold uppercase tracking-wide opacity-80"><?= e($label) ?></div>
                <div class="text-lg font-bold mt-1"><?= e($desc) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="mt-12 grid md:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xl">1</div>
        <h3 class="mt-4 text-lg font-bold">Transaksi Instan</h3>
        <p class="text-slate-500 mt-2 text-sm">Pemrosesan real-time dengan integrasi provider (mock / Digiflazz). Dapatkan notifikasi sukses dalam hitungan detik.</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xl">2</div>
        <h3 class="mt-4 text-lg font-bold">Harga Khusus Reseller</h3>
        <p class="text-slate-500 mt-2 text-sm">Role customer, reseller, dan admin dengan markup harga berbeda. Cocok untuk bisnis loket/agen PPOB.</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-xl">3</div>
        <h3 class="mt-4 text-lg font-bold">API H2H Siap Pakai</h3>
        <p class="text-slate-500 mt-2 text-sm">Integrasikan ke sistem eksternal dengan API key per user. Cek saldo, harga, dan transaksi via endpoint JSON.</p>
    </div>
</section>

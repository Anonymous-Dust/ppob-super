<?php
$current = $_SERVER['REQUEST_URI'] ?? '/';
$nav = [
    ['/admin', 'Dashboard', 'M3 12l9-9 9 9M5 10v10h14V10'],
    ['/admin/products', 'Produk', 'M4 4h16v4H4zM4 10h16v10H4z'],
    ['/admin/transactions', 'Transaksi', 'M3 6h18M3 12h18M3 18h18'],
    ['/admin/deposits', 'Deposit', 'M12 2v20M2 12h20'],
    ['/admin/users', 'User', 'M12 11a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0'],
];
?>
<aside class="w-64 bg-slate-950 text-slate-200 flex-shrink-0 hidden lg:flex lg:flex-col">
    <div class="px-6 py-5 border-b border-slate-800 flex items-center gap-2 text-white font-bold text-lg">
        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-rose-600">A</span>
        Admin Panel
    </div>
    <nav class="flex-1 px-4 py-6 space-y-1 text-sm">
        <?php foreach ($nav as [$path, $label, $icon]):
            $active = rtrim($current, '/') === rtrim($path, '/')
                || ($path !== '/admin' && str_starts_with($current, rtrim($path, '/')));
        ?>
            <a href="<?= url($path) ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?= $active ? 'bg-rose-600 text-white' : 'text-slate-300 hover:bg-slate-800' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="<?= $icon ?>" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
        <div class="pt-4 border-t border-slate-800 mt-4">
            <a href="<?= url('/dashboard') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 5l-7 7 7 7M2 12h20" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Ke User Area
            </a>
        </div>
    </nav>
    <div class="px-6 py-4 border-t border-slate-800 text-xs text-slate-500">
        v1.0 &middot; Admin
    </div>
</aside>

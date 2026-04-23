<?php use App\Core\Auth; $u = Auth::user(); ?>
<header class="bg-white border-b border-slate-200">
    <div class="flex items-center justify-between px-6 lg:px-8 py-4">
        <div>
            <h1 class="text-lg font-semibold text-slate-900"><?= e($title ?? 'Dashboard') ?></h1>
            <p class="text-xs text-slate-500">Halo, <?= e($u['full_name']) ?> <span class="ml-1 inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase <?= $u['role'] === 'admin' ? 'bg-rose-100 text-rose-700' : ($u['role'] === 'reseller' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') ?>"><?= e($u['role']) ?></span></p>
        </div>
        <div class="flex items-center gap-4">
            <div class="hidden md:block text-right">
                <div class="text-[10px] uppercase tracking-wide text-slate-500">Saldo</div>
                <div class="font-bold text-emerald-600 text-lg"><?= rupiah((int) $u['balance']) ?></div>
            </div>
            <form method="POST" action="<?= url('/logout') ?>">
                <?= csrf_field() ?>
                <button class="text-sm font-medium text-rose-600 hover:text-rose-700">Logout</button>
            </form>
        </div>
    </div>
</header>

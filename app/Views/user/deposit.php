<?php
$badge = function ($s) {
    return match ($s) {
        'approved' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Disetujui</span>',
        'pending' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Pending</span>',
        'rejected' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">Ditolak</span>',
        default => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">' . e($s) . '</span>',
    };
};
?>
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="font-bold text-lg">Topup Saldo</h3>
        <p class="text-sm text-slate-500 mt-1">Buat permintaan deposit. Admin akan mengonfirmasi setelah dana masuk.</p>
        <form method="POST" action="<?= url('/deposit') ?>" class="mt-4 space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah (Rp)</label>
                <input type="number" name="amount" min="10000" step="1000" required placeholder="100000" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
                <p class="text-xs text-slate-500 mt-1">Minimal Rp 10.000, maksimal Rp 50.000.000.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Metode</label>
                <select name="method" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
                    <option value="bank_transfer">Transfer Bank</option>
                    <option value="qris">QRIS</option>
                    <option value="ewallet">E-Wallet</option>
                </select>
            </div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg">Buat Deposit</button>
            <p class="text-xs text-slate-500 text-center">Akan ada kode unik 1-999 ditambahkan ke total transfer.</p>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="font-bold">Riwayat Deposit</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">Ref</th>
                        <th class="px-6 py-3 text-right">Jumlah</th>
                        <th class="px-6 py-3 text-right">Total</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-left">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (!$deposits): ?>
                        <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada deposit.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($deposits as $d): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 font-mono"><a href="<?= url('/deposit/' . $d['ref']) ?>" class="text-indigo-600 hover:underline"><?= e($d['ref']) ?></a></td>
                            <td class="px-6 py-3 text-right"><?= rupiah((int) $d['amount']) ?></td>
                            <td class="px-6 py-3 text-right font-semibold"><?= rupiah((int) $d['total']) ?></td>
                            <td class="px-6 py-3 text-center"><?= $badge($d['status']) ?></td>
                            <td class="px-6 py-3 text-slate-500"><?= e($d['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

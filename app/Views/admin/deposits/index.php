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
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h3 class="font-bold">Permintaan Deposit</h3>
        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="text-sm border border-slate-300 rounded-lg px-3 py-1.5">
                <option value="">Semua status</option>
                <?php foreach (['pending', 'approved', 'rejected'] as $s): ?>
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
                    <th class="px-6 py-3 text-right">Jumlah</th>
                    <th class="px-6 py-3 text-right">Total</th>
                    <th class="px-6 py-3 text-center">Metode</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($deposits as $d): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-mono"><?= e($d['ref']) ?></td>
                        <td class="px-6 py-3"><?= e($d['username']) ?></td>
                        <td class="px-6 py-3 text-right"><?= rupiah((int) $d['amount']) ?></td>
                        <td class="px-6 py-3 text-right font-semibold"><?= rupiah((int) $d['total']) ?></td>
                        <td class="px-6 py-3 text-center capitalize text-slate-500"><?= e(str_replace('_', ' ', $d['method'])) ?></td>
                        <td class="px-6 py-3 text-center"><?= $badge($d['status']) ?></td>
                        <td class="px-6 py-3 text-center whitespace-nowrap">
                            <?php if ($d['status'] === 'pending'): ?>
                                <form method="POST" action="<?= url('/admin/deposits/' . $d['id'] . '/approve') ?>" class="inline">
                                    <?= csrf_field() ?>
                                    <button onclick="return confirm('Approve deposit <?= e($d['ref']) ?>?')" class="text-emerald-600 hover:underline text-xs">Approve</button>
                                </form>
                                <form method="POST" action="<?= url('/admin/deposits/' . $d['id'] . '/reject') ?>" class="inline ml-2">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="note" value="Ditolak admin">
                                    <button onclick="return confirm('Tolak deposit <?= e($d['ref']) ?>?')" class="text-rose-600 hover:underline text-xs">Reject</button>
                                </form>
                            <?php else: ?>
                                <span class="text-slate-400 text-xs">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

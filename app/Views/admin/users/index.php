<div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h3 class="font-bold">Daftar User</h3>
        <span class="text-sm text-slate-500"><?= count($users) ?> user</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Username</th>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-center">Role</th>
                    <th class="px-6 py-3 text-right">Saldo</th>
                    <th class="px-6 py-3 text-center">Aktif</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($users as $u): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-mono"><?= e($u['username']) ?></td>
                        <td class="px-6 py-3"><?= e($u['full_name']) ?></td>
                        <td class="px-6 py-3 text-slate-500"><?= e($u['email']) ?></td>
                        <td class="px-6 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase <?= $u['role'] === 'admin' ? 'bg-rose-100 text-rose-700' : ($u['role'] === 'reseller' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') ?>"><?= e($u['role']) ?></span>
                        </td>
                        <td class="px-6 py-3 text-right font-semibold text-emerald-600"><?= rupiah((int) $u['balance']) ?></td>
                        <td class="px-6 py-3 text-center">
                            <?php if ((int) $u['is_active']): ?>
                                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                            <?php else: ?>
                                <span class="inline-block w-2 h-2 rounded-full bg-slate-400"></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <a href="<?= url('/admin/users/' . $u['id'] . '/edit') ?>" class="text-indigo-600 hover:underline text-xs">Kelola</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

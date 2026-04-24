<div class="grid lg:grid-cols-2 gap-6 max-w-5xl">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="font-bold text-lg">Kelola User: <?= e($user['username']) ?></h3>
        <form method="POST" action="<?= url('/admin/users/' . $user['id'] . '/edit') ?>" class="mt-4 space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input name="full_name" value="<?= e($user['full_name']) ?>" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">No. HP</label>
                <input name="phone" value="<?= e($user['phone']) ?>" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Role</label>
                    <select name="role" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
                        <?php foreach (['customer', 'reseller', 'admin'] as $r): ?>
                            <option value="<?= $r ?>" <?= $user['role'] === $r ? 'selected' : '' ?>><?= e(ucfirst($r)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select name="is_active" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
                        <option value="1" <?= (int) $user['is_active'] === 1 ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= (int) $user['is_active'] === 0 ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Reset Password (opsional)</label>
                <input type="password" name="password" minlength="8" placeholder="(kosongkan bila tidak diganti)" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
            </div>
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg">Simpan Perubahan</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="font-bold text-lg">Penyesuaian Saldo</h3>
        <p class="text-sm text-slate-500 mt-1">Saldo saat ini: <span class="font-bold text-emerald-600"><?= rupiah((int) $user['balance']) ?></span></p>
        <form method="POST" action="<?= url('/admin/users/' . $user['id'] . '/topup') ?>" class="mt-4 space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah (positif = tambah, negatif = kurangi)</label>
                <input type="number" name="amount" required step="1000" placeholder="50000 atau -50000" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
                <input name="note" value="Topup manual admin" class="w-full px-4 py-2.5 rounded-lg border border-slate-300">
            </div>
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-lg">Sesuaikan Saldo</button>
        </form>
        <p class="text-xs text-slate-500 mt-4">Ada log tersimpan di tabel <code>balance_logs</code>.</p>
    </div>
</div>

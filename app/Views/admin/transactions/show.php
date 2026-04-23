<div class="max-w-2xl">
    <a href="<?= url('/admin/transactions') ?>" class="text-sm text-rose-600 font-medium">&larr; Kembali</a>
    <div class="mt-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <h3 class="font-bold text-xl">Transaksi <span class="font-mono"><?= e($transaction['ref']) ?></span></h3>
        <dl class="mt-5 grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-slate-500">Produk</dt><dd class="text-right font-semibold"><?= e($transaction['product_name']) ?></dd>
            <dt class="text-slate-500">Kode</dt><dd class="text-right font-mono"><?= e($transaction['product_code']) ?></dd>
            <dt class="text-slate-500">Kategori</dt><dd class="text-right capitalize"><?= e($transaction['category']) ?></dd>
            <dt class="text-slate-500">Tujuan</dt><dd class="text-right"><?= e($transaction['target']) ?></dd>
            <dt class="text-slate-500">Harga</dt><dd class="text-right text-indigo-600 font-bold"><?= rupiah((int) $transaction['price']) ?></dd>
            <dt class="text-slate-500">Status</dt><dd class="text-right capitalize font-semibold"><?= e($transaction['status']) ?></dd>
            <?php if ($transaction['sn']): ?><dt class="text-slate-500">SN</dt><dd class="text-right font-mono break-all"><?= e($transaction['sn']) ?></dd><?php endif; ?>
            <?php if ($transaction['provider_ref']): ?><dt class="text-slate-500">Provider Ref</dt><dd class="text-right font-mono"><?= e($transaction['provider_ref']) ?></dd><?php endif; ?>
            <?php if ($transaction['message']): ?><dt class="text-slate-500">Pesan</dt><dd class="text-right"><?= e($transaction['message']) ?></dd><?php endif; ?>
            <dt class="text-slate-500">Dibuat</dt><dd class="text-right"><?= e($transaction['created_at']) ?></dd>
        </dl>

        <form method="POST" action="<?= url('/admin/transactions/' . $transaction['id'] . '/status') ?>" class="mt-6 border-t pt-5 space-y-3">
            <?= csrf_field() ?>
            <h4 class="font-semibold">Ubah Status Manual</h4>
            <div class="grid md:grid-cols-3 gap-3">
                <select name="status" class="px-4 py-2.5 rounded-lg border border-slate-300">
                    <option value="success">Sukses</option>
                    <option value="pending">Pending</option>
                    <option value="failed">Gagal</option>
                </select>
                <input name="sn" placeholder="Serial / Token (opsional)" class="px-4 py-2.5 rounded-lg border border-slate-300">
                <input name="message" placeholder="Pesan (opsional)" class="px-4 py-2.5 rounded-lg border border-slate-300">
            </div>
            <button onclick="return confirm('Ubah status transaksi ini? Perubahan ke failed akan mengembalikan saldo.')" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-5 py-2.5 rounded-lg">Simpan Status</button>
        </form>
    </div>
</div>

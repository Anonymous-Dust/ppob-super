<div class="max-w-xl mx-auto">
    <a href="<?= url('/deposit') ?>" class="text-sm text-indigo-600 font-medium">&larr; Kembali</a>
    <div class="mt-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="text-xs uppercase text-slate-500">Detail Deposit</div>
        <div class="font-mono text-xl font-bold mt-1"><?= e($deposit['ref']) ?></div>

        <div class="mt-6 bg-gradient-to-br from-indigo-600 to-purple-700 text-white rounded-xl p-5">
            <div class="text-xs uppercase opacity-80">Total yang harus ditransfer</div>
            <div class="text-4xl font-extrabold mt-1"><?= rupiah((int) $deposit['total']) ?></div>
            <div class="text-sm mt-2 opacity-90">
                Rp <?= number_format((int) $deposit['amount'], 0, ',', '.') ?> + kode unik <?= (int) $deposit['unique_code'] ?>
            </div>
        </div>

        <dl class="mt-6 grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-slate-500">Metode</dt><dd class="text-right capitalize font-semibold"><?= e(str_replace('_', ' ', $deposit['method'])) ?></dd>
            <dt class="text-slate-500">Status</dt><dd class="text-right font-semibold capitalize"><?= e($deposit['status']) ?></dd>
            <dt class="text-slate-500">Dibuat</dt><dd class="text-right"><?= e($deposit['created_at']) ?></dd>
            <?php if ($deposit['note']): ?>
            <dt class="text-slate-500">Catatan</dt><dd class="text-right"><?= e($deposit['note']) ?></dd>
            <?php endif; ?>
        </dl>

        <?php if ($deposit['status'] === 'pending'): ?>
            <div class="mt-6 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 p-4 text-sm">
                <strong>Instruksi:</strong> Transfer <strong>persis</strong> sebesar <?= rupiah((int) $deposit['total']) ?> ke rekening tujuan.
                Saldo otomatis ditambahkan setelah admin memverifikasi.
            </div>
        <?php endif; ?>
    </div>
</div>

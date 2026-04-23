<div class="grid lg:grid-cols-2 gap-6 max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h3 class="font-bold text-lg">Profil</h3>
        <form method="POST" action="<?= url('/profile') ?>" class="mt-4 space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                <input value="<?= e($user['username']) ?>" disabled class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-50">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input value="<?= e($user['email']) ?>" disabled class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-50">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input name="full_name" value="<?= e($user['full_name']) ?>" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">No. HP</label>
                <input name="phone" value="<?= e($user['phone']) ?>" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
            </div>
            <hr>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                    <input type="password" name="password" minlength="8" placeholder="(kosongkan bila tidak diganti)" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi</label>
                    <input type="password" name="password_confirmation" minlength="8" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
                </div>
            </div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg">Simpan Profil</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h3 class="font-bold text-lg">API Key (H2H)</h3>
        <p class="text-sm text-slate-500 mt-1">Gunakan key ini untuk integrasi sistem eksternal via endpoint <code class="bg-slate-100 px-1 rounded">/api/*</code>.</p>
        <div class="mt-4 bg-slate-900 text-emerald-300 rounded-lg p-4 font-mono text-sm break-all">
            <?= e($user['api_key']) ?>
        </div>
        <div class="mt-3 text-sm text-slate-500 space-y-1">
            <div>Header: <code class="bg-slate-100 px-1 rounded">X-Api-Username: <?= e($user['username']) ?></code></div>
            <div>Header: <code class="bg-slate-100 px-1 rounded">X-Api-Key: &lt;api_key&gt;</code></div>
        </div>
        <form method="POST" action="<?= url('/profile/api-key') ?>" class="mt-4">
            <?= csrf_field() ?>
            <button onclick="return confirm('Rotasi API key? Key lama langsung tidak berlaku.')" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium">Rotasi API Key</button>
        </form>

        <div class="mt-6 border-t pt-4">
            <h4 class="font-semibold text-sm">Contoh cURL</h4>
            <pre class="bg-slate-900 text-slate-200 rounded-lg p-3 text-xs overflow-x-auto mt-2">curl -X POST <?= url('/api/transaction') ?> \
  -H 'X-Api-Username: <?= e($user['username']) ?>' \
  -H 'X-Api-Key: &lt;api_key&gt;' \
  -H 'Content-Type: application/json' \
  -d '{"product_code":"TSEL10","target":"081234567890"}'</pre>
        </div>
    </div>
</div>

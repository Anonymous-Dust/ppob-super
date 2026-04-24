<div class="max-w-md mx-auto mt-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <h2 class="text-2xl font-bold">Masuk ke PPOB Super</h2>
        <p class="text-sm text-slate-500 mt-1">Gunakan akun demo: <code class="px-1 bg-slate-100 rounded">demo</code> / <code class="px-1 bg-slate-100 rounded">demo1234</code></p>
        <form method="POST" action="<?= url('/login') ?>" class="mt-6 space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username atau Email</label>
                <input name="identifier" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input name="password" type="password" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
            </div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg">Login</button>
        </form>
        <p class="text-sm text-center mt-6 text-slate-500">Belum punya akun? <a href="<?= url('/register') ?>" class="text-indigo-600 font-medium">Daftar di sini</a></p>
    </div>
</div>

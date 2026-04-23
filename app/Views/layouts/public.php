<?php use App\Core\Auth; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'PPOB Super') ?> &middot; PPOB Super</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',system-ui,sans-serif}</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
<nav class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="<?= url('/') ?>" class="flex items-center gap-2 font-extrabold text-xl text-indigo-600">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-600 text-white">P</span>
            PPOB Super
        </a>
        <div class="flex items-center gap-3 text-sm">
            <?php if (Auth::check()): ?>
                <a href="<?= url(Auth::isAdmin() ? '/admin' : '/dashboard') ?>" class="px-3 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Masuk Dashboard</a>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="px-3 py-2 rounded-lg hover:bg-slate-100">Login</a>
                <a href="<?= url('/register') ?>" class="px-3 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<?php include BASE_PATH . '/app/Views/partials/flash.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-8">
<?= $_content ?>
</main>
<footer class="py-10 text-center text-sm text-slate-500">
    &copy; <?= date('Y') ?> PPOB Super &middot; PHP Native &middot;
    <a class="hover:text-indigo-600" href="<?= url('/') ?>">Home</a>
</footer>
</body>
</html>

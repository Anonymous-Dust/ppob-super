<?php
use App\Core\Auth;
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Dashboard') ?> &middot; PPOB Super</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',system-ui,sans-serif}</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
<div class="flex min-h-screen">
    <?php include BASE_PATH . '/app/Views/partials/sidebar_user.php'; ?>
    <div class="flex-1 flex flex-col min-w-0">
        <?php include BASE_PATH . '/app/Views/partials/topbar.php'; ?>
        <?php include BASE_PATH . '/app/Views/partials/flash.php'; ?>
        <main class="p-6 lg:p-8 flex-1">
            <?= $_content ?>
        </main>
    </div>
</div>
</body>
</html>

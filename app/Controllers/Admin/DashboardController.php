<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Request;
use App\Core\View;
use App\Models\Transaction;
use App\Models\User;

class DashboardController
{
    public function index(Request $request): void
    {
        $userCount = User::count();
        $txStats = Transaction::statsToday();
        $pendingDeposits = (int) (Database::fetch("SELECT COUNT(*) AS c FROM deposits WHERE status = 'pending'")['c'] ?? 0);
        $totalProducts = (int) (Database::fetch('SELECT COUNT(*) AS c FROM products WHERE is_active = 1')['c'] ?? 0);
        $recentTx = Transaction::all(10);
        View::send('admin', 'admin/dashboard', [
            'title' => 'Admin Dashboard',
            'userCount' => $userCount,
            'txStats' => $txStats,
            'pendingDeposits' => $pendingDeposits,
            'totalProducts' => $totalProducts,
            'recentTx' => $recentTx,
        ]);
    }
}

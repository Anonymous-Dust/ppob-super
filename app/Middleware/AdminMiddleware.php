<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;

class AdminMiddleware
{
    public function handle(Request $request): void
    {
        if (!Auth::check()) {
            flash('error', 'Silakan login terlebih dahulu.');
            redirect('/login');
        }
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo 'Akses ditolak (khusus admin).';
            exit;
        }
    }
}

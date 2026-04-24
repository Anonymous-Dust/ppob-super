<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Database;
use App\Core\Request;
use App\Core\View;

class ApiAuthMiddleware
{
    public function handle(Request $request): void
    {
        $username = $request->header('X-Api-Username') ?? $request->input('username');
        $apiKey = $request->header('X-Api-Key') ?? $request->input('api_key');

        if (!$username || !$apiKey) {
            View::json(['status' => 'error', 'message' => 'Missing credentials'], 401);
            exit;
        }

        $user = Database::fetch(
            'SELECT * FROM users WHERE username = ? AND api_key = ? AND is_active = 1 LIMIT 1',
            [$username, $apiKey]
        );
        if (!$user) {
            View::json(['status' => 'error', 'message' => 'Invalid credentials'], 401);
            exit;
        }

        $_SESSION['api_user'] = $user;
    }
}

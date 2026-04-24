<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Request;
use App\Core\View;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;

class H2HController
{
    public function balance(Request $request): void
    {
        $user = $_SESSION['api_user'] ?? null;
        if (!$user) {
            View::json(['status' => 'error', 'message' => 'Unauthorized'], 401);
            return;
        }
        $fresh = User::find((int) $user['id']);
        View::json([
            'status' => 'success',
            'data' => [
                'username' => $fresh['username'],
                'balance' => (int) $fresh['balance'],
                'role' => $fresh['role'],
            ],
        ]);
    }

    public function transaction(Request $request): void
    {
        $user = $_SESSION['api_user'] ?? null;
        if (!$user) {
            View::json(['status' => 'error', 'message' => 'Unauthorized'], 401);
            return;
        }
        $productCode = (string) $request->input('product_code');
        $target = (string) $request->input('target');
        if ($productCode === '' || $target === '') {
            View::json(['status' => 'error', 'message' => 'product_code and target are required'], 422);
            return;
        }
        $result = TransactionService::purchase((int) $user['id'], $productCode, $target);
        if (!$result['success']) {
            View::json([
                'status' => 'error',
                'message' => $result['message'] ?? 'Transaction failed',
                'ref' => $result['ref'] ?? null,
                'data' => $result['data'] ?? null,
            ], 422);
            return;
        }
        View::json([
            'status' => 'success',
            'message' => $result['message'] ?? 'ok',
            'ref' => $result['ref'],
            'data' => $result['data'],
        ]);
    }

    public function status(Request $request, string $ref): void
    {
        $user = $_SESSION['api_user'] ?? null;
        if (!$user) {
            View::json(['status' => 'error', 'message' => 'Unauthorized'], 401);
            return;
        }
        $tx = Transaction::findByRef($ref);
        if (!$tx || (int) $tx['user_id'] !== (int) $user['id']) {
            View::json(['status' => 'error', 'message' => 'Transaction not found'], 404);
            return;
        }
        View::json(['status' => 'success', 'data' => $tx]);
    }
}

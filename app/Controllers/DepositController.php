<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\Deposit;
use App\Services\DepositService;

class DepositController
{
    public function index(Request $request): void
    {
        $userId = (int) Auth::id();
        View::send('app', 'user/deposit', [
            'title' => 'Deposit Saldo',
            'deposits' => Deposit::forUser($userId, 50),
        ]);
    }

    public function create(Request $request): void
    {
        $amount = (int) $request->input('amount', 0);
        $method = (string) $request->input('method', 'bank_transfer');
        $result = DepositService::create((int) Auth::id(), $amount, $method);
        if (!$result['success']) {
            flash('error', $result['message'] ?? 'Gagal membuat deposit.');
            redirect('/deposit');
        }
        flash('success', 'Deposit dibuat. Transfer persis Rp ' . number_format($result['total'], 0, ',', '.') . ' (termasuk kode unik ' . $result['unique_code'] . ').');
        redirect('/deposit/' . $result['ref']);
    }

    public function show(Request $request, string $ref): void
    {
        $d = Deposit::findByRef($ref);
        if (!$d || (int) $d['user_id'] !== Auth::id()) {
            flash('error', 'Deposit tidak ditemukan.');
            redirect('/deposit');
        }
        View::send('app', 'user/deposit_show', [
            'title' => 'Detail Deposit',
            'deposit' => $d,
        ]);
    }
}

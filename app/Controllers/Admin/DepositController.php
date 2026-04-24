<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\View;
use App\Models\Deposit;
use App\Services\DepositService;

class DepositController
{
    public function index(Request $request): void
    {
        $status = (string) $request->query('status', '');
        View::send('admin', 'admin/deposits/index', [
            'title' => 'Kelola Deposit',
            'deposits' => Deposit::all(200, 0, $status !== '' ? $status : null),
            'statusFilter' => $status,
        ]);
    }

    public function approve(Request $request, string $id): void
    {
        $result = DepositService::approve((int) $id, 'Disetujui admin');
        if (!$result['success']) {
            flash('error', $result['message'] ?? 'Gagal approve deposit.');
        } else {
            flash('success', 'Deposit disetujui dan saldo ditambahkan.');
        }
        redirect('/admin/deposits');
    }

    public function reject(Request $request, string $id): void
    {
        $note = trim((string) $request->input('note', 'Ditolak admin'));
        $result = DepositService::reject((int) $id, $note);
        if (!$result['success']) {
            flash('error', $result['message'] ?? 'Gagal reject deposit.');
        } else {
            flash('success', 'Deposit ditolak.');
        }
        redirect('/admin/deposits');
    }
}

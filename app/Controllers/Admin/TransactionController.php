<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\View;
use App\Models\Transaction;
use App\Models\User;

class TransactionController
{
    public function index(Request $request): void
    {
        $status = (string) $request->query('status', '');
        $list = Transaction::all(200, 0, $status !== '' ? $status : null);
        View::send('admin', 'admin/transactions/index', [
            'title' => 'Semua Transaksi',
            'transactions' => $list,
            'statusFilter' => $status,
        ]);
    }

    public function show(Request $request, string $id): void
    {
        $tx = Transaction::find((int) $id);
        if (!$tx) {
            flash('error', 'Transaksi tidak ditemukan.');
            redirect('/admin/transactions');
        }
        View::send('admin', 'admin/transactions/show', [
            'title' => 'Detail Transaksi',
            'transaction' => $tx,
        ]);
    }

    public function updateStatus(Request $request, string $id): void
    {
        $tx = Transaction::find((int) $id);
        if (!$tx) {
            flash('error', 'Transaksi tidak ditemukan.');
            redirect('/admin/transactions');
        }
        $newStatus = (string) $request->input('status');
        if (!in_array($newStatus, ['success', 'failed', 'pending'], true)) {
            flash('error', 'Status tidak valid.');
            redirect('/admin/transactions/' . $id);
        }
        $oldStatus = $tx['status'];
        Transaction::updateStatus((int) $id, $newStatus, $request->input('sn'), $request->input('message'));

        // Refund jika status diubah ke failed dari non-failed
        if ($newStatus === 'failed' && $oldStatus !== 'failed') {
            User::addBalance((int) $tx['user_id'], (int) $tx['price'], 'refund', 'Refund manual ' . $tx['ref'], $tx['ref']);
        }
        // Debit kembali jika status diubah dari failed ke success (kompensasi refund)
        if ($oldStatus === 'failed' && $newStatus === 'success') {
            try {
                User::addBalance((int) $tx['user_id'], -((int) $tx['price']), 'manual_debit', 'Koreksi status ' . $tx['ref'], $tx['ref']);
            } catch (\Throwable $e) {
                flash('error', 'Koreksi saldo gagal: ' . $e->getMessage());
                redirect('/admin/transactions/' . $id);
            }
        }
        flash('success', 'Status diperbarui.');
        redirect('/admin/transactions/' . $id);
    }
}

<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\View;
use App\Models\User;

class UserController
{
    public function index(Request $request): void
    {
        View::send('admin', 'admin/users/index', [
            'title' => 'Kelola User',
            'users' => User::all(200),
        ]);
    }

    public function edit(Request $request, string $id): void
    {
        $user = User::find((int) $id);
        if (!$user) {
            flash('error', 'User tidak ditemukan.');
            redirect('/admin/users');
        }
        View::send('admin', 'admin/users/edit', [
            'title' => 'Edit User',
            'user' => $user,
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $user = User::find((int) $id);
        if (!$user) {
            flash('error', 'User tidak ditemukan.');
            redirect('/admin/users');
        }
        $data = [
            'full_name' => trim((string) $request->input('full_name')),
            'phone' => trim((string) $request->input('phone')),
            'role' => in_array($request->input('role'), ['customer', 'reseller', 'admin'], true) ? $request->input('role') : 'customer',
            'is_active' => (int) $request->input('is_active', 1),
        ];
        $newPass = (string) $request->input('password');
        if ($newPass !== '') {
            if (strlen($newPass) < 8) {
                flash('error', 'Password minimal 8 karakter.');
                redirect('/admin/users/' . $id . '/edit');
            }
            $data['password'] = password_hash($newPass, PASSWORD_BCRYPT);
        }
        User::update((int) $id, $data);
        flash('success', 'User diperbarui.');
        redirect('/admin/users');
    }

    public function topup(Request $request, string $id): void
    {
        $amount = (int) $request->input('amount', 0);
        $note = trim((string) $request->input('note', 'Topup manual admin'));
        if ($amount === 0) {
            flash('error', 'Jumlah tidak valid.');
            redirect('/admin/users/' . $id . '/edit');
        }
        try {
            User::addBalance((int) $id, $amount, $amount > 0 ? 'admin_topup' : 'admin_adjust', $note);
            flash('success', 'Saldo disesuaikan.');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect('/admin/users/' . $id . '/edit');
    }
}

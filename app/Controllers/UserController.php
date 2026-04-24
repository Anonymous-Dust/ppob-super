<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\Transaction;
use App\Models\User;

class UserController
{
    public function dashboard(Request $request): void
    {
        $user = Auth::user();
        $txs = Transaction::forUser((int) $user['id'], 10);
        View::send('app', 'user/dashboard', [
            'title' => 'Dashboard',
            'user' => $user,
            'transactions' => $txs,
        ]);
    }

    public function profile(Request $request): void
    {
        View::send('app', 'user/profile', [
            'title' => 'Profil',
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): void
    {
        $user = Auth::user();
        $data = [
            'full_name' => trim((string) $request->input('full_name')),
            'phone' => trim((string) $request->input('phone')),
        ];
        $newPass = (string) $request->input('password');
        $confirm = (string) $request->input('password_confirmation');
        if ($newPass !== '') {
            if (strlen($newPass) < 8) {
                flash('error', 'Password minimal 8 karakter.');
                redirect('/profile');
            }
            if ($newPass !== $confirm) {
                flash('error', 'Konfirmasi password tidak cocok.');
                redirect('/profile');
            }
            $data['password'] = password_hash($newPass, PASSWORD_BCRYPT);
        }
        User::update((int) $user['id'], $data);
        flash('success', 'Profil diperbarui.');
        redirect('/profile');
    }

    public function rotateApiKey(Request $request): void
    {
        $user = Auth::user();
        $key = User::rotateApiKey((int) $user['id']);
        flash('success', 'API key baru: ' . $key);
        redirect('/profile');
    }
}

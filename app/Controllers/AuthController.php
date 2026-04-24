<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\User;

class AuthController
{
    public function showLogin(Request $request): void
    {
        if (Auth::check()) {
            redirect(Auth::isAdmin() ? '/admin' : '/dashboard');
        }
        View::send('public', 'auth/login', ['title' => 'Login']);
    }

    public function login(Request $request): void
    {
        $id = trim((string) $request->input('identifier'));
        $pass = (string) $request->input('password');
        if ($id === '' || $pass === '') {
            flash('error', 'Username/email dan password wajib diisi.');
            redirect('/login');
        }
        if (!Auth::attempt($id, $pass)) {
            flash('error', 'Kredensial tidak cocok atau akun tidak aktif.');
            redirect('/login');
        }
        redirect(Auth::isAdmin() ? '/admin' : '/dashboard');
    }

    public function showRegister(Request $request): void
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        View::send('public', 'auth/register', ['title' => 'Daftar']);
    }

    public function register(Request $request): void
    {
        $data = [
            'username' => trim((string) $request->input('username')),
            'email' => trim((string) $request->input('email')),
            'full_name' => trim((string) $request->input('full_name')),
            'phone' => trim((string) $request->input('phone')),
            'password' => (string) $request->input('password'),
            'role' => 'customer',
        ];
        $confirm = (string) $request->input('password_confirmation');

        $errors = [];
        if (!preg_match('/^[a-zA-Z0-9_]{4,32}$/', $data['username'])) {
            $errors[] = 'Username 4-32 karakter (huruf/angka/underscore).';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email tidak valid.';
        }
        if (strlen($data['password']) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        }
        if ($data['password'] !== $confirm) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }
        if ($data['full_name'] === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if ($errors) {
            flash('error', implode(' ', $errors));
            $_SESSION['_old'] = $data;
            redirect('/register');
        }

        $result = User::create($data);
        unset($_SESSION['_old']);
        if (!$result['success']) {
            flash('error', $result['message'] ?? 'Gagal mendaftar.');
            redirect('/register');
        }
        $user = User::find((int) $result['id']);
        if ($user) {
            Auth::login($user);
        }
        flash('success', 'Registrasi berhasil, selamat datang!');
        redirect('/dashboard');
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        redirect('/');
    }
}

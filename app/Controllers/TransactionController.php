<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransactionService;

class TransactionController
{
    public function catalog(Request $request): void
    {
        View::send('app', 'user/catalog', [
            'title' => 'Katalog Produk',
            'categories' => Product::categories(),
        ]);
    }

    public function category(Request $request, string $category): void
    {
        $products = Product::all(['category' => $category, 'is_active' => 1]);
        $role = Auth::role() ?? 'customer';
        View::send('app', 'user/category', [
            'title' => 'Katalog ' . ucfirst($category),
            'category' => $category,
            'products' => $products,
            'role' => $role,
        ]);
    }

    public function showBuy(Request $request, string $code): void
    {
        $product = Product::findByCode($code);
        if (!$product || (int) $product['is_active'] === 0) {
            flash('error', 'Produk tidak tersedia.');
            redirect('/catalog');
        }
        $role = Auth::role() ?? 'customer';
        View::send('app', 'user/buy', [
            'title' => 'Beli ' . $product['name'],
            'product' => $product,
            'price' => Product::priceFor($product, $role),
        ]);
    }

    public function buy(Request $request, string $code): void
    {
        $target = trim((string) $request->input('target'));
        $userId = Auth::id();
        $result = TransactionService::purchase($userId, $code, $target);
        if (!$result['success']) {
            flash('error', $result['message'] ?? 'Transaksi gagal.');
            if (!empty($result['ref'])) {
                redirect('/transaction/' . $result['ref']);
            }
            redirect('/buy/' . $code);
        }
        redirect('/transaction/' . $result['ref']);
    }

    public function history(Request $request): void
    {
        $txs = Transaction::forUser((int) Auth::id(), 100);
        View::send('app', 'user/history', [
            'title' => 'Riwayat Transaksi',
            'transactions' => $txs,
        ]);
    }

    public function show(Request $request, string $ref): void
    {
        $tx = Transaction::findByRef($ref);
        if (!$tx || (int) $tx['user_id'] !== Auth::id() && !Auth::isAdmin()) {
            flash('error', 'Transaksi tidak ditemukan.');
            redirect('/history');
        }
        View::send('app', 'user/transaction', [
            'title' => 'Detail Transaksi',
            'transaction' => $tx,
        ]);
    }
}

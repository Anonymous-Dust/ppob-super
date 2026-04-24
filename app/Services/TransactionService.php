<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;

class TransactionService
{
    /**
     * Create a PPOB transaction: debit user balance, call provider, update status.
     *
     * @return array{success:bool, message?:string, transaction_id?:int, ref?:string, data?:array}
     */
    public static function purchase(int $userId, string $productCode, string $target): array
    {
        $user = User::find($userId);
        if (!$user) {
            return ['success' => false, 'message' => 'User tidak ditemukan'];
        }
        $product = Product::findByCode($productCode);
        if (!$product || (int) $product['is_active'] === 0) {
            return ['success' => false, 'message' => 'Produk tidak tersedia'];
        }
        $target = trim($target);
        if ($target === '') {
            return ['success' => false, 'message' => 'Nomor/ID tujuan wajib diisi'];
        }
        $price = Product::priceFor($product, $user['role']);
        if ((int) $user['balance'] < $price) {
            return ['success' => false, 'message' => 'Saldo tidak mencukupi'];
        }

        $ref = generate_ref('TRX');

        try {
            $txId = Database::transaction(function () use ($user, $product, $target, $price, $ref) {
                User::addBalance((int) $user['id'], -$price, 'purchase', 'Pembelian ' . $product['name'] . ' ke ' . $target, $ref);
                return Transaction::create([
                    'ref' => $ref,
                    'user_id' => (int) $user['id'],
                    'product_id' => (int) $product['id'],
                    'product_code' => $product['code'],
                    'product_name' => $product['name'],
                    'category' => $product['category'],
                    'target' => $target,
                    'price' => $price,
                    'status' => 'pending',
                ]);
            });
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        $provider = PpobProviderFactory::make();
        $result = $provider->process([
            'ref' => $ref,
            'product_code' => $product['code'],
            'product_name' => $product['name'],
            'target' => $target,
            'price' => $price,
        ]);

        $status = $result['status'] ?? 'failed';
        Transaction::updateStatus(
            (int) $txId,
            $status,
            $result['sn'] ?? null,
            $result['message'] ?? null,
            $result['provider_ref'] ?? null
        );

        // Refund on failure
        if ($status === 'failed') {
            User::addBalance((int) $user['id'], $price, 'refund', 'Refund ' . $ref, $ref);
        }

        $tx = Transaction::find((int) $txId);
        return [
            'success' => $status !== 'failed',
            'message' => $result['message'] ?? null,
            'transaction_id' => (int) $txId,
            'ref' => $ref,
            'data' => $tx,
        ];
    }
}

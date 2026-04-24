<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Transaction
{
    public static function create(array $data): int
    {
        return Database::insert(
            'INSERT INTO transactions (ref, user_id, product_id, product_code, product_name, category, target, price, status, provider_ref, sn, message, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['ref'],
                $data['user_id'],
                $data['product_id'],
                $data['product_code'],
                $data['product_name'],
                $data['category'],
                $data['target'],
                $data['price'],
                $data['status'] ?? 'pending',
                $data['provider_ref'] ?? null,
                $data['sn'] ?? null,
                $data['message'] ?? null,
                now(),
                now(),
            ]
        );
    }

    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM transactions WHERE id = ? LIMIT 1', [$id]);
    }

    public static function findByRef(string $ref): ?array
    {
        return Database::fetch('SELECT * FROM transactions WHERE ref = ? LIMIT 1', [$ref]);
    }

    public static function updateStatus(int $id, string $status, ?string $sn = null, ?string $message = null, ?string $providerRef = null): void
    {
        Database::execute(
            'UPDATE transactions SET status = ?, sn = COALESCE(?, sn), message = COALESCE(?, message), provider_ref = COALESCE(?, provider_ref), updated_at = ? WHERE id = ?',
            [$status, $sn, $message, $providerRef, now(), $id]
        );
    }

    public static function forUser(int $userId, int $limit = 50, int $offset = 0): array
    {
        return Database::fetchAll(
            'SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC LIMIT ? OFFSET ?',
            [$userId, $limit, $offset]
        );
    }

    public static function all(int $limit = 100, int $offset = 0, ?string $status = null): array
    {
        $sql = 'SELECT t.*, u.username FROM transactions t JOIN users u ON u.id = t.user_id';
        $params = [];
        if ($status) {
            $sql .= ' WHERE t.status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY t.id DESC LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;
        return Database::fetchAll($sql, $params);
    }

    public static function statsToday(): array
    {
        $driver = Database::driver();
        $dateExpr = $driver === 'mysql' ? 'DATE(created_at)' : "DATE(created_at)";
        $rows = Database::fetchAll(
            "SELECT status, COUNT(*) AS c, COALESCE(SUM(price), 0) AS total FROM transactions WHERE {$dateExpr} = ? GROUP BY status",
            [date('Y-m-d')]
        );
        $stats = ['success' => 0, 'pending' => 0, 'failed' => 0, 'revenue' => 0];
        foreach ($rows as $r) {
            $stats[$r['status']] = (int) $r['c'];
            if ($r['status'] === 'success') {
                $stats['revenue'] = (int) $r['total'];
            }
        }
        return $stats;
    }
}

<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Deposit
{
    public static function create(array $data): int
    {
        return Database::insert(
            'INSERT INTO deposits (ref, user_id, amount, method, unique_code, total, status, payment_ref, note, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['ref'],
                $data['user_id'],
                $data['amount'],
                $data['method'] ?? 'bank_transfer',
                $data['unique_code'] ?? 0,
                $data['total'] ?? $data['amount'],
                $data['status'] ?? 'pending',
                $data['payment_ref'] ?? null,
                $data['note'] ?? null,
                now(),
                now(),
            ]
        );
    }

    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM deposits WHERE id = ? LIMIT 1', [$id]);
    }

    public static function findByRef(string $ref): ?array
    {
        return Database::fetch('SELECT * FROM deposits WHERE ref = ? LIMIT 1', [$ref]);
    }

    public static function updateStatus(int $id, string $status, ?string $note = null): void
    {
        Database::execute('UPDATE deposits SET status = ?, note = COALESCE(?, note), updated_at = ? WHERE id = ?', [$status, $note, now(), $id]);
    }

    public static function forUser(int $userId, int $limit = 50, int $offset = 0): array
    {
        return Database::fetchAll('SELECT * FROM deposits WHERE user_id = ? ORDER BY id DESC LIMIT ? OFFSET ?', [$userId, $limit, $offset]);
    }

    public static function all(int $limit = 100, int $offset = 0, ?string $status = null): array
    {
        $sql = 'SELECT d.*, u.username FROM deposits d JOIN users u ON u.id = d.user_id';
        $params = [];
        if ($status) {
            $sql .= ' WHERE d.status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY d.id DESC LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;
        return Database::fetchAll($sql, $params);
    }
}

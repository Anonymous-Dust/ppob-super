<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE id = ? LIMIT 1', [$id]);
    }

    public static function findByIdentifier(string $identifier): ?array
    {
        return Database::fetch(
            'SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1',
            [$identifier, $identifier]
        );
    }

    public static function findByUsername(string $username): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE username = ? LIMIT 1', [$username]);
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE email = ? LIMIT 1', [$email]);
    }

    /**
     * @return array{success:bool, id?:int, message?:string}
     */
    public static function create(array $data): array
    {
        if (self::findByUsername($data['username'])) {
            return ['success' => false, 'message' => 'Username sudah dipakai'];
        }
        if (self::findByEmail($data['email'])) {
            return ['success' => false, 'message' => 'Email sudah terdaftar'];
        }
        $id = Database::insert(
            'INSERT INTO users (username, email, password, full_name, phone, role, balance, api_key, is_active, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)',
            [
                $data['username'],
                $data['email'],
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['full_name'] ?? $data['username'],
                $data['phone'] ?? null,
                $data['role'] ?? 'customer',
                $data['balance'] ?? 0,
                bin2hex(random_bytes(24)),
                now(),
                now(),
            ]
        );
        return ['success' => true, 'id' => $id];
    }

    public static function update(int $id, array $data): void
    {
        $fields = [];
        $params = [];
        foreach ($data as $k => $v) {
            $fields[] = "{$k} = ?";
            $params[] = $v;
        }
        $fields[] = 'updated_at = ?';
        $params[] = now();
        $params[] = $id;
        Database::execute('UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?', $params);
    }

    public static function addBalance(int $id, int $amount, string $type, string $description, ?string $ref = null): void
    {
        Database::transaction(function () use ($id, $amount, $type, $description, $ref): void {
            $user = Database::fetch('SELECT balance FROM users WHERE id = ? LIMIT 1', [$id]);
            if (!$user) {
                throw new \RuntimeException('User not found');
            }
            $before = (int) $user['balance'];
            $after = $before + $amount;
            if ($after < 0) {
                throw new \RuntimeException('Saldo tidak mencukupi');
            }
            Database::execute('UPDATE users SET balance = ?, updated_at = ? WHERE id = ?', [$after, now(), $id]);
            Database::insert(
                'INSERT INTO balance_logs (user_id, amount, balance_before, balance_after, type, description, ref, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$id, $amount, $before, $after, $type, $description, $ref, now()]
            );
        });
    }

    public static function all(int $limit = 100, int $offset = 0): array
    {
        return Database::fetchAll('SELECT id, username, email, full_name, phone, role, balance, is_active, created_at FROM users ORDER BY id DESC LIMIT ? OFFSET ?', [$limit, $offset]);
    }

    public static function count(): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS c FROM users');
        return (int) ($row['c'] ?? 0);
    }

    public static function rotateApiKey(int $id): string
    {
        $key = bin2hex(random_bytes(24));
        Database::execute('UPDATE users SET api_key = ?, updated_at = ? WHERE id = ?', [$key, now(), $id]);
        return $key;
    }
}

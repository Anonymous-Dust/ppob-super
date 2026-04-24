<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Product
{
    public static function all(array $filters = []): array
    {
        $sql = 'SELECT * FROM products WHERE 1=1';
        $params = [];
        if (!empty($filters['category'])) {
            $sql .= ' AND category = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['operator'])) {
            $sql .= ' AND operator = ?';
            $params[] = $filters['operator'];
        }
        if (isset($filters['is_active'])) {
            $sql .= ' AND is_active = ?';
            $params[] = (int) $filters['is_active'];
        }
        $sql .= ' ORDER BY category ASC, operator ASC, price ASC';
        return Database::fetchAll($sql, $params);
    }

    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM products WHERE id = ? LIMIT 1', [$id]);
    }

    public static function findByCode(string $code): ?array
    {
        return Database::fetch('SELECT * FROM products WHERE code = ? LIMIT 1', [$code]);
    }

    public static function categories(): array
    {
        $rows = Database::fetchAll('SELECT DISTINCT category FROM products WHERE is_active = 1 ORDER BY category ASC');
        return array_map(fn($r) => $r['category'], $rows);
    }

    public static function operators(string $category): array
    {
        $rows = Database::fetchAll('SELECT DISTINCT operator FROM products WHERE category = ? AND is_active = 1 ORDER BY operator ASC', [$category]);
        return array_map(fn($r) => $r['operator'], $rows);
    }

    public static function create(array $data): int
    {
        return Database::insert(
            'INSERT INTO products (code, name, category, operator, price, reseller_price, customer_price, description, is_active, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['code'],
                $data['name'],
                $data['category'],
                $data['operator'],
                $data['price'],
                $data['reseller_price'] ?? $data['price'],
                $data['customer_price'] ?? $data['price'],
                $data['description'] ?? null,
                (int) ($data['is_active'] ?? 1),
                now(),
                now(),
            ]
        );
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
        Database::execute('UPDATE products SET ' . implode(', ', $fields) . ' WHERE id = ?', $params);
    }

    public static function delete(int $id): void
    {
        Database::execute('DELETE FROM products WHERE id = ?', [$id]);
    }

    public static function priceFor(array $product, string $role): int
    {
        return match ($role) {
            'reseller' => (int) $product['reseller_price'],
            'admin' => (int) $product['price'],
            default => (int) $product['customer_price'],
        };
    }
}

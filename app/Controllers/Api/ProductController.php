<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Request;
use App\Core\View;
use App\Models\Product;

class ProductController
{
    public function index(Request $request): void
    {
        $filters = ['is_active' => 1];
        if ($cat = $request->query('category')) {
            $filters['category'] = (string) $cat;
        }
        if ($op = $request->query('operator')) {
            $filters['operator'] = (string) $op;
        }
        $role = $_SESSION['api_user']['role'] ?? 'reseller';
        $products = array_map(function ($p) use ($role) {
            return [
                'code' => $p['code'],
                'name' => $p['name'],
                'category' => $p['category'],
                'operator' => $p['operator'],
                'price' => Product::priceFor($p, $role),
            ];
        }, Product::all($filters));

        View::json(['status' => 'success', 'data' => $products]);
    }
}

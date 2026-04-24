<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\View;
use App\Models\Product;

class ProductController
{
    public function index(Request $request): void
    {
        $category = (string) $request->query('category', '');
        $filters = [];
        if ($category !== '') {
            $filters['category'] = $category;
        }
        View::send('admin', 'admin/products/index', [
            'title' => 'Kelola Produk',
            'products' => Product::all($filters),
            'selectedCategory' => $category,
            'categories' => Product::categories(),
        ]);
    }

    public function create(Request $request): void
    {
        View::send('admin', 'admin/products/form', [
            'title' => 'Tambah Produk',
            'product' => null,
        ]);
    }

    public function store(Request $request): void
    {
        $data = $this->validate($request);
        if (Product::findByCode($data['code'])) {
            flash('error', 'Kode produk sudah ada.');
            redirect('/admin/products/create');
        }
        Product::create($data);
        flash('success', 'Produk ditambahkan.');
        redirect('/admin/products');
    }

    public function edit(Request $request, string $id): void
    {
        $product = Product::find((int) $id);
        if (!$product) {
            flash('error', 'Produk tidak ditemukan.');
            redirect('/admin/products');
        }
        View::send('admin', 'admin/products/form', [
            'title' => 'Edit Produk',
            'product' => $product,
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $product = Product::find((int) $id);
        if (!$product) {
            flash('error', 'Produk tidak ditemukan.');
            redirect('/admin/products');
        }
        $data = $this->validate($request);
        unset($data['code']); // code is immutable
        Product::update((int) $id, $data);
        flash('success', 'Produk diperbarui.');
        redirect('/admin/products');
    }

    public function delete(Request $request, string $id): void
    {
        Product::delete((int) $id);
        flash('success', 'Produk dihapus.');
        redirect('/admin/products');
    }

    private function validate(Request $request): array
    {
        $categoriesAllowed = ['pulsa', 'data', 'pln', 'ewallet', 'pdam', 'bpjs', 'game'];
        $category = strtolower(trim((string) $request->input('category')));
        if (!in_array($category, $categoriesAllowed, true)) {
            flash('error', 'Kategori tidak valid.');
            back();
        }
        $price = (int) $request->input('price', 0);
        $reseller = (int) $request->input('reseller_price', $price);
        $customer = (int) $request->input('customer_price', $price);
        if ($price <= 0) {
            flash('error', 'Harga harus > 0.');
            back();
        }
        return [
            'code' => strtoupper(trim((string) $request->input('code'))),
            'name' => trim((string) $request->input('name')),
            'category' => $category,
            'operator' => trim((string) $request->input('operator')),
            'price' => $price,
            'reseller_price' => $reseller,
            'customer_price' => $customer,
            'description' => trim((string) $request->input('description')),
            'is_active' => (int) $request->input('is_active', 1),
        ];
    }
}

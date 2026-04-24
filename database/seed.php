<?php
declare(strict_types=1);

// Seed products for the PPOB catalog. Idempotent by product code.

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/Core/bootstrap.php';

use App\Core\Database;
use App\Models\Product;
use App\Models\User;

$products = [
    // ===== Pulsa =====
    ['code' => 'TSEL5',   'name' => 'Telkomsel Rp 5.000',   'category' => 'pulsa', 'operator' => 'Telkomsel',  'base' => 5500],
    ['code' => 'TSEL10',  'name' => 'Telkomsel Rp 10.000',  'category' => 'pulsa', 'operator' => 'Telkomsel',  'base' => 10500],
    ['code' => 'TSEL20',  'name' => 'Telkomsel Rp 20.000',  'category' => 'pulsa', 'operator' => 'Telkomsel',  'base' => 20250],
    ['code' => 'TSEL50',  'name' => 'Telkomsel Rp 50.000',  'category' => 'pulsa', 'operator' => 'Telkomsel',  'base' => 49650],
    ['code' => 'TSEL100', 'name' => 'Telkomsel Rp 100.000', 'category' => 'pulsa', 'operator' => 'Telkomsel',  'base' => 98900],
    ['code' => 'ISAT5',   'name' => 'Indosat Rp 5.000',     'category' => 'pulsa', 'operator' => 'Indosat',    'base' => 5450],
    ['code' => 'ISAT10',  'name' => 'Indosat Rp 10.000',    'category' => 'pulsa', 'operator' => 'Indosat',    'base' => 10450],
    ['code' => 'ISAT25',  'name' => 'Indosat Rp 25.000',    'category' => 'pulsa', 'operator' => 'Indosat',    'base' => 24750],
    ['code' => 'XL5',     'name' => 'XL Rp 5.000',          'category' => 'pulsa', 'operator' => 'XL',         'base' => 5550],
    ['code' => 'XL10',    'name' => 'XL Rp 10.000',         'category' => 'pulsa', 'operator' => 'XL',         'base' => 10550],
    ['code' => 'XL25',    'name' => 'XL Rp 25.000',         'category' => 'pulsa', 'operator' => 'XL',         'base' => 25250],
    ['code' => 'TRI5',    'name' => 'Tri Rp 5.000',         'category' => 'pulsa', 'operator' => 'Tri',        'base' => 5450],
    ['code' => 'TRI10',   'name' => 'Tri Rp 10.000',        'category' => 'pulsa', 'operator' => 'Tri',        'base' => 10250],
    ['code' => 'SMART5',  'name' => 'Smartfren Rp 5.000',   'category' => 'pulsa', 'operator' => 'Smartfren',  'base' => 5400],
    ['code' => 'SMART10', 'name' => 'Smartfren Rp 10.000',  'category' => 'pulsa', 'operator' => 'Smartfren',  'base' => 10350],

    // ===== Paket Data =====
    ['code' => 'TSELD1GB',  'name' => 'Telkomsel Data 1GB / 7 hari', 'category' => 'data', 'operator' => 'Telkomsel', 'base' => 15000],
    ['code' => 'TSELD3GB',  'name' => 'Telkomsel Data 3GB / 30 hari','category' => 'data', 'operator' => 'Telkomsel', 'base' => 35000],
    ['code' => 'ISATD5GB',  'name' => 'Indosat Data 5GB / 30 hari',  'category' => 'data', 'operator' => 'Indosat',   'base' => 45000],
    ['code' => 'XLD2GB',    'name' => 'XL Data 2GB / 30 hari',       'category' => 'data', 'operator' => 'XL',        'base' => 25000],
    ['code' => 'TRID5GB',   'name' => 'Tri Data 5GB / 30 hari',      'category' => 'data', 'operator' => 'Tri',       'base' => 30000],

    // ===== Token PLN =====
    ['code' => 'PLN20',   'name' => 'Token PLN Rp 20.000',  'category' => 'pln',  'operator' => 'PLN', 'base' => 20500],
    ['code' => 'PLN50',   'name' => 'Token PLN Rp 50.000',  'category' => 'pln',  'operator' => 'PLN', 'base' => 50500],
    ['code' => 'PLN100',  'name' => 'Token PLN Rp 100.000', 'category' => 'pln',  'operator' => 'PLN', 'base' => 100500],
    ['code' => 'PLN200',  'name' => 'Token PLN Rp 200.000', 'category' => 'pln',  'operator' => 'PLN', 'base' => 200500],
    ['code' => 'PLN500',  'name' => 'Token PLN Rp 500.000', 'category' => 'pln',  'operator' => 'PLN', 'base' => 500500],
    ['code' => 'PLN1000', 'name' => 'Token PLN Rp 1.000.000','category' => 'pln', 'operator' => 'PLN', 'base' => 1000500],

    // ===== E-Wallet =====
    ['code' => 'GOPAY10',  'name' => 'GoPay Rp 10.000',  'category' => 'ewallet', 'operator' => 'GoPay',  'base' => 11000],
    ['code' => 'GOPAY50',  'name' => 'GoPay Rp 50.000',  'category' => 'ewallet', 'operator' => 'GoPay',  'base' => 51000],
    ['code' => 'OVO20',    'name' => 'OVO Rp 20.000',    'category' => 'ewallet', 'operator' => 'OVO',    'base' => 21000],
    ['code' => 'OVO100',   'name' => 'OVO Rp 100.000',   'category' => 'ewallet', 'operator' => 'OVO',    'base' => 101000],
    ['code' => 'DANA25',   'name' => 'DANA Rp 25.000',   'category' => 'ewallet', 'operator' => 'DANA',   'base' => 26000],
    ['code' => 'SHOPEE50', 'name' => 'ShopeePay Rp 50.000','category' => 'ewallet','operator' => 'ShopeePay', 'base' => 51000],

    // ===== PDAM =====
    ['code' => 'PDAMJKT',  'name' => 'PDAM Jakarta (tagihan)', 'category' => 'pdam', 'operator' => 'PDAM Jakarta', 'base' => 2500],
    ['code' => 'PDAMBDG',  'name' => 'PDAM Bandung (tagihan)', 'category' => 'pdam', 'operator' => 'PDAM Bandung', 'base' => 2500],
    ['code' => 'PDAMSBY',  'name' => 'PDAM Surabaya (tagihan)','category' => 'pdam', 'operator' => 'PDAM Surabaya','base' => 2500],

    // ===== BPJS =====
    ['code' => 'BPJSKES',  'name' => 'BPJS Kesehatan (tagihan)',        'category' => 'bpjs', 'operator' => 'BPJS Kesehatan',       'base' => 2500],
    ['code' => 'BPJSKET',  'name' => 'BPJS Ketenagakerjaan (tagihan)',  'category' => 'bpjs', 'operator' => 'BPJS Ketenagakerjaan', 'base' => 2500],

    // ===== Voucher Game =====
    ['code' => 'MLBB86',    'name' => 'Mobile Legends 86 Diamond',  'category' => 'game', 'operator' => 'Mobile Legends', 'base' => 20500],
    ['code' => 'MLBB172',   'name' => 'Mobile Legends 172 Diamond', 'category' => 'game', 'operator' => 'Mobile Legends', 'base' => 40500],
    ['code' => 'FF70',      'name' => 'Free Fire 70 Diamond',       'category' => 'game', 'operator' => 'Free Fire',      'base' => 10000],
    ['code' => 'FF140',     'name' => 'Free Fire 140 Diamond',      'category' => 'game', 'operator' => 'Free Fire',      'base' => 20000],
    ['code' => 'PUBG60',    'name' => 'PUBG Mobile 60 UC',          'category' => 'game', 'operator' => 'PUBG Mobile',    'base' => 15500],
    ['code' => 'STEAM60',   'name' => 'Steam Wallet Rp 60.000',     'category' => 'game', 'operator' => 'Steam',          'base' => 65000],
    ['code' => 'GENSHIN60', 'name' => 'Genshin Impact 60 Genesis',  'category' => 'game', 'operator' => 'Genshin Impact', 'base' => 15500],
];

$db = Database::connection();
echo "Seeding products...\n";
foreach ($products as $p) {
    $base = (int) $p['base'];
    $reseller = $base + 500;
    $customer = $base + 1500;
    $existing = Product::findByCode($p['code']);
    if ($existing) {
        Product::update((int) $existing['id'], [
            'name' => $p['name'],
            'category' => $p['category'],
            'operator' => $p['operator'],
            'price' => $base,
            'reseller_price' => $reseller,
            'customer_price' => $customer,
            'is_active' => 1,
        ]);
        continue;
    }
    Product::create([
        'code' => $p['code'],
        'name' => $p['name'],
        'category' => $p['category'],
        'operator' => $p['operator'],
        'price' => $base,
        'reseller_price' => $reseller,
        'customer_price' => $customer,
        'description' => null,
        'is_active' => 1,
    ]);
}
echo "Products seeded: " . count($products) . "\n";

// Default users
$admin = User::findByUsername('admin');
if (!$admin) {
    User::create([
        'username' => 'admin',
        'email' => 'admin@ppob.local',
        'password' => 'admin123',
        'full_name' => 'Administrator',
        'role' => 'admin',
        'balance' => 0,
    ]);
    echo "Created admin / admin123\n";
}

$demo = User::findByUsername('demo');
if (!$demo) {
    User::create([
        'username' => 'demo',
        'email' => 'demo@ppob.local',
        'password' => 'demo1234',
        'full_name' => 'Demo Customer',
        'role' => 'customer',
        'balance' => 500000,
    ]);
    echo "Created demo / demo1234 (balance Rp 500.000)\n";
}

$reseller = User::findByUsername('reseller');
if (!$reseller) {
    User::create([
        'username' => 'reseller',
        'email' => 'reseller@ppob.local',
        'password' => 'reseller1234',
        'full_name' => 'Demo Reseller',
        'role' => 'reseller',
        'balance' => 1000000,
    ]);
    echo "Created reseller / reseller1234 (balance Rp 1.000.000)\n";
}

echo "Done.\n";

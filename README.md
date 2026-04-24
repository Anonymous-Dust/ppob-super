# PPOB Super

Aplikasi **pulsa & PPOB (Payment Point Online Banking)** lengkap yang dibangun dengan **PHP 8.1 native** — tanpa framework, tanpa Composer (self-contained). Cocok sebagai starter untuk bisnis loket/agen pulsa, reseller, dan integrasi H2H.

![PHP](https://img.shields.io/badge/PHP-8.1+-777bb4) ![License](https://img.shields.io/badge/license-MIT-green)

## Fitur Utama

- 🔐 **Auth + CSRF** — register, login, role-based access (customer, reseller, admin), session regeneration
- 🛒 **Katalog lengkap** — Pulsa, Paket Data, Token PLN, E-Wallet, PDAM, BPJS, Voucher Game
- 💳 **Transaksi end-to-end** dengan auto-refund bila gagal
- 💰 **Deposit saldo** dengan kode unik + approval admin, mutasi tercatat di `balance_logs`
- 👥 **Role reseller** dengan markup harga berbeda (modal / reseller / customer)
- 📊 **Dashboard admin** — CRUD produk, kelola user, kelola deposit, ubah status transaksi
- 🔌 **API H2H** (JSON) untuk integrasi sistem eksternal, dengan API key per user
- 🧩 **Provider pluggable** — default mock, siap diganti ke **Digiflazz**
- 💸 **Payment gateway pluggable** — default mock (kode unik), stub Midtrans disediakan
- 🎨 **UI modern** dengan Tailwind CSS (via CDN), responsif desktop & mobile
- 🗄️ **DB fleksibel** — SQLite (default, zero-config) atau MySQL/MariaDB

## Stack

- PHP 8.1+ native (tidak pakai Laravel/CodeIgniter/Symfony)
- PDO (SQLite atau MySQL)
- Tailwind CSS via CDN (tidak butuh Node.js)
- Zero external PHP dependency (no Composer required)

## Struktur Direktori

```
ppob-super/
├── public/              # Web root (document root untuk Apache/Nginx)
│   ├── index.php        # Front controller
│   └── .htaccess
├── app/
│   ├── Core/            # Router, Request, Database, View, Auth, bootstrap, helpers
│   ├── Controllers/     # HTTP controllers (user, admin, api)
│   ├── Middleware/      # AuthMiddleware, AdminMiddleware, ApiAuthMiddleware
│   ├── Models/          # User, Product, Transaction, Deposit
│   ├── Services/        # TransactionService, DepositService, Ppob providers
│   └── Views/           # Template PHP + Tailwind (layouts, partials, errors)
├── config/
│   └── routes.php
├── database/
│   ├── schema.sql
│   └── seed.php
├── bin/
│   └── migrate.php
└── storage/             # logs & sessions
```

## Instalasi Cepat (Local Dev, SQLite)

```bash
# 1. Clone & masuk ke folder
git clone <repo-url>
cd ppob-super

# 2. Pastikan PHP 8.1+ terinstall dengan ekstensi: pdo_sqlite, mbstring, curl
php --version

# 3. Siapkan env
cp .env.example .env

# 4. Jalankan migrasi & seed
php bin/migrate.php
php database/seed.php

# 5. Jalankan built-in server
php -S localhost:8000 -t public
```

Buka <http://localhost:8000>. Login dengan:

| Role      | Username   | Password       | Saldo Awal |
| --------- | ---------- | -------------- | ---------- |
| Admin     | `admin`    | `admin123`     | Rp 0       |
| Customer  | `demo`     | `demo1234`     | Rp 500.000 |
| Reseller  | `reseller` | `reseller1234` | Rp 1.000.000 |

## Setup MySQL (Produksi / XAMPP / Laragon)

Edit `.env`:

```dotenv
DB_DRIVER=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=ppob_super
DB_USER=root
DB_PASS=yourpass
```

Lalu:

```bash
mysql -u root -p -e "CREATE DATABASE ppob_super CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php bin/migrate.php
php database/seed.php
```

Di Apache/Nginx, arahkan **DocumentRoot ke `public/`**.

## Integrasi Provider Asli (Digiflazz)

Ubah di `.env`:

```dotenv
PPOB_PROVIDER=digiflazz
DIGIFLAZZ_USERNAME=your_username
DIGIFLAZZ_API_KEY=your_api_key
```

Lihat [`app/Services/DigiflazzProvider.php`](app/Services/DigiflazzProvider.php) — sudah mengimplementasikan endpoint transaksi Digiflazz. Untuk provider lain, buat kelas baru yang implement `PpobProviderInterface` dan daftarkan di `PpobProviderFactory`.

## API H2H (untuk Integrasi Eksternal)

Setiap user punya `api_key` unik. Autentikasi via header:

```
X-Api-Username: <username>
X-Api-Key: <api_key>
```

### `GET /api/balance`

```json
{"status":"success","data":{"username":"demo","balance":500000,"role":"customer"}}
```

### `GET /api/products?category=pulsa`

```json
{"status":"success","data":[{"code":"TSEL10","name":"Telkomsel Rp 10.000","category":"pulsa","operator":"Telkomsel","price":12000}, ...]}
```

### `POST /api/transaction`

```bash
curl -X POST http://localhost:8000/api/transaction \
  -H 'X-Api-Username: demo' \
  -H 'X-Api-Key: <your_api_key>' \
  -H 'Content-Type: application/json' \
  -d '{"product_code":"TSEL10","target":"081234567890"}'
```

Response:

```json
{"status":"success","ref":"TRX240423153000ABCDE","data":{"status":"success","sn":"...",...}}
```

### `GET /api/transaction/{ref}`

Cek status transaksi berdasarkan reference.

## Role & Markup Harga

Tiap produk punya tiga harga:

- `price` — harga modal (yang dibeli admin ke provider)
- `reseller_price` — harga yang dibayar reseller
- `customer_price` — harga yang dibayar customer akhir

User dengan role `reseller` otomatis mendapat harga reseller; `customer` mendapat harga customer. Admin kelola semua di **Admin → Produk**.

## Deposit & Saldo

- User membuat permintaan deposit dari menu **Deposit Saldo**
- Sistem generate kode unik 1-999 → user transfer total = `amount + unique_code`
- Admin lihat di **Admin → Deposit**, klik **Approve** → saldo user bertambah otomatis
- Semua perubahan saldo tercatat di `balance_logs` (type: `deposit`, `purchase`, `refund`, `admin_topup`, dst.)

## Keamanan

- Password di-hash `password_hash(PASSWORD_BCRYPT)`
- **CSRF token** untuk semua form POST (kecuali endpoint `/api/*` yang pakai API key)
- Session cookie `HttpOnly` + `SameSite=Lax` + regenerate ID saat login
- Prepared statements (PDO) untuk semua query — aman dari SQL injection
- Target input di-sanitize & di-escape saat ditampilkan (`htmlspecialchars`)
- Security headers (X-Content-Type-Options, X-Frame-Options, Referrer-Policy) via `.htaccess`

## Pengembangan Lanjutan

Ide fitur yang bisa ditambahkan:
- Webhook callback Midtrans/Duitku untuk auto-approve deposit
- QRIS dinamis & payment page
- Cron untuk polling status transaksi pending ke provider
- Notifikasi WhatsApp via Fonnte/Wablas setelah transaksi sukses
- Laporan laba-rugi per periode
- Multi-tenant (beberapa loket/sub-agen)

## License

MIT.

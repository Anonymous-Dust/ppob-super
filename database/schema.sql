-- PPOB Super schema (compatible with SQLite 3 and MySQL 5.7+)
-- Use INTEGER for numeric columns; sizes are a hint for MySQL.

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(64) NOT NULL UNIQUE,
    email VARCHAR(128) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(128) NOT NULL,
    phone VARCHAR(32),
    role VARCHAR(16) NOT NULL DEFAULT 'customer',
    balance INTEGER NOT NULL DEFAULT 0,
    api_key VARCHAR(128),
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at DATETIME,
    updated_at DATETIME
);

CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(32) NOT NULL UNIQUE,
    name VARCHAR(128) NOT NULL,
    category VARCHAR(32) NOT NULL,
    operator VARCHAR(32) NOT NULL,
    price INTEGER NOT NULL,
    reseller_price INTEGER NOT NULL,
    customer_price INTEGER NOT NULL,
    description TEXT,
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at DATETIME,
    updated_at DATETIME
);

CREATE INDEX IF NOT EXISTS idx_products_category ON products (category);
CREATE INDEX IF NOT EXISTS idx_products_operator ON products (operator);

CREATE TABLE IF NOT EXISTS transactions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ref VARCHAR(32) NOT NULL UNIQUE,
    user_id INTEGER NOT NULL,
    product_id INTEGER,
    product_code VARCHAR(32) NOT NULL,
    product_name VARCHAR(128) NOT NULL,
    category VARCHAR(32) NOT NULL,
    target VARCHAR(64) NOT NULL,
    price INTEGER NOT NULL,
    status VARCHAR(16) NOT NULL DEFAULT 'pending',
    provider_ref VARCHAR(64),
    sn VARCHAR(255),
    message TEXT,
    created_at DATETIME,
    updated_at DATETIME
);

CREATE INDEX IF NOT EXISTS idx_tx_user ON transactions (user_id);
CREATE INDEX IF NOT EXISTS idx_tx_status ON transactions (status);

CREATE TABLE IF NOT EXISTS deposits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ref VARCHAR(32) NOT NULL UNIQUE,
    user_id INTEGER NOT NULL,
    amount INTEGER NOT NULL,
    method VARCHAR(32) NOT NULL DEFAULT 'bank_transfer',
    unique_code INTEGER NOT NULL DEFAULT 0,
    total INTEGER NOT NULL,
    status VARCHAR(16) NOT NULL DEFAULT 'pending',
    payment_ref VARCHAR(128),
    note TEXT,
    created_at DATETIME,
    updated_at DATETIME
);

CREATE INDEX IF NOT EXISTS idx_dep_user ON deposits (user_id);
CREATE INDEX IF NOT EXISTS idx_dep_status ON deposits (status);

CREATE TABLE IF NOT EXISTS balance_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    amount INTEGER NOT NULL,
    balance_before INTEGER NOT NULL,
    balance_after INTEGER NOT NULL,
    type VARCHAR(32) NOT NULL,
    description TEXT,
    ref VARCHAR(64),
    created_at DATETIME
);

CREATE INDEX IF NOT EXISTS idx_bal_user ON balance_logs (user_id);

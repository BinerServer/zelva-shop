-- Zelva Shop — skema SQLite (tes lokal saja; produksi pakai schema.sql MySQL).
CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id TEXT NOT NULL UNIQUE, user_id TEXT,
    subtotal INTEGER NOT NULL CHECK (subtotal >= 0),
    shipping_cost INTEGER NOT NULL DEFAULT 0, discount INTEGER NOT NULL DEFAULT 0,
    gross_amount INTEGER NOT NULL CHECK (gross_amount >= 0),
    status TEXT NOT NULL DEFAULT 'pending_payment',
    recipient_name TEXT, recipient_phone TEXT, address TEXT,
    province TEXT, city TEXT, subdistrict TEXT, subdistrict_code TEXT, postal_code TEXT,
    courier TEXT, service TEXT, quote_id TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_orders_status ON orders (status);
CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id TEXT NOT NULL REFERENCES orders (order_id),
    provider TEXT NOT NULL DEFAULT 'midtrans', method TEXT NOT NULL DEFAULT 'qris',
    transaction_id TEXT, qr_url TEXT, expires_at TEXT,
    va_number TEXT, bank TEXT, unique_code INTEGER, transfer_amount INTEGER, proof_path TEXT,
    status TEXT NOT NULL DEFAULT 'pending',
    paid_at TEXT, last_payload TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_payments_order ON payments (order_id);
CREATE UNIQUE INDEX IF NOT EXISTS uq_payments_order ON payments (order_id);
CREATE INDEX IF NOT EXISTS idx_payments_unique_code ON payments (unique_code);
CREATE TABLE IF NOT EXISTS shipments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id TEXT NOT NULL REFERENCES orders (order_id),
    courier TEXT NOT NULL, service TEXT, resi TEXT UNIQUE,
    source TEXT NOT NULL DEFAULT 'agregator', status TEXT NOT NULL DEFAULT 'created',
    quote_id TEXT, last_synced_at TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_shipments_order ON shipments (order_id);
CREATE TABLE IF NOT EXISTS tracking_events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    shipment_id INTEGER NOT NULL REFERENCES shipments (id),
    event_time TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    raw_status TEXT NOT NULL, raw_description TEXT, label TEXT NOT NULL, location TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (shipment_id, raw_status, event_time)
);

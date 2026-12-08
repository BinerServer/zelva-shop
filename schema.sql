-- ============================================================================
-- Zelva Shop — skema MySQL (shared hosting / cPanel phpMyAdmin).
-- Import sekali lewat phpMyAdmin. 4 tabel, sama seperti starter Flask.
-- ============================================================================

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64) NOT NULL UNIQUE,
    user_id VARCHAR(64) NULL,
    subtotal INT NOT NULL CHECK (subtotal >= 0),
    shipping_cost INT NOT NULL DEFAULT 0 CHECK (shipping_cost >= 0),
    discount INT NOT NULL DEFAULT 0 CHECK (discount >= 0),
    gross_amount INT NOT NULL CHECK (gross_amount >= 0),
    status VARCHAR(32) NOT NULL DEFAULT 'pending_payment',
    recipient_name VARCHAR(128), recipient_phone VARCHAR(32),
    address TEXT, province VARCHAR(64), city VARCHAR(64),
    subdistrict VARCHAR(64), subdistrict_code VARCHAR(32), postal_code VARCHAR(16),
    courier VARCHAR(32), service VARCHAR(32), quote_id VARCHAR(64),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_orders_status (status), INDEX idx_orders_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64) NOT NULL,
    provider VARCHAR(32) NOT NULL DEFAULT 'midtrans',
    method VARCHAR(32) NOT NULL DEFAULT 'qris',
    transaction_id VARCHAR(64), qr_url TEXT, expires_at DATETIME,
    va_number VARCHAR(64), bank VARCHAR(32),
    unique_code INT, transfer_amount INT, proof_path VARCHAR(255),
    status VARCHAR(32) NOT NULL DEFAULT 'pending',
    paid_at DATETIME, last_payload TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_payments_order (order_id), INDEX idx_payments_txn (transaction_id),
    INDEX idx_payments_unique_code (unique_code),
    UNIQUE KEY uq_payments_order (order_id),
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS shipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64) NOT NULL,
    courier VARCHAR(32) NOT NULL, service VARCHAR(32),
    resi VARCHAR(64) UNIQUE, source VARCHAR(16) NOT NULL DEFAULT 'agregator',
    status VARCHAR(32) NOT NULL DEFAULT 'created',
    quote_id VARCHAR(64), last_synced_at DATETIME,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_shipments_order (order_id), INDEX idx_shipments_resi (resi),
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tracking_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shipment_id INT NOT NULL,
    event_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    raw_status VARCHAR(64) NOT NULL, raw_description TEXT,
    label VARCHAR(128) NOT NULL, location VARCHAR(128),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_tracking (shipment_id, raw_status, event_time),
    INDEX idx_tracking_shipment (shipment_id, event_time),
    FOREIGN KEY (shipment_id) REFERENCES shipments(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- BarangKu - Database Schema MySQL
-- File: config/schema.sql
--
-- Jalankan file ini sekali untuk membuat struktur database.
-- Command: mysql -u root -p < config/schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS barangku_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE barangku_db;

-- ── Tabel: kategori ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS kategori (
    id         INT          UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    emoji      VARCHAR(10)  NOT NULL DEFAULT '📦',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Tabel: barang ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS barang (
    id           INT           UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sku          VARCHAR(50)   NOT NULL UNIQUE,
    nama         VARCHAR(200)  NOT NULL,
    kategori_id  INT           UNSIGNED,
    satuan       VARCHAR(30)   NOT NULL DEFAULT 'pcs',
    stok         INT           NOT NULL DEFAULT 0,
    harga        DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    lokasi       VARCHAR(100),
    min_stok     INT           NOT NULL DEFAULT 5,
    deskripsi    TEXT,
    created_at   TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL,
    INDEX idx_sku   (sku),
    INDEX idx_nama  (nama),
    INDEX idx_stok  (stok)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Tabel: transaksi ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS transaksi (
    id           INT           UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    barang_id    INT           UNSIGNED NOT NULL,
    tipe         ENUM('masuk', 'keluar') NOT NULL,
    jumlah       INT           NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    pihak        VARCHAR(200),          -- supplier (masuk) / tujuan (keluar)
    keterangan   TEXT,
    created_at   TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE,
    INDEX idx_tipe       (tipe),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Data Awal: Kategori ──────────────────────────────────────
INSERT INTO kategori (nama, emoji) VALUES
    ('Elektronik',  '💻'),
    ('Alat Tulis',  '✏️'),
    ('Furniture',   '🪑'),
    ('Jaringan',    '🌐'),
    ('Konsumabel',  '🖨️');

-- ── Data Awal: Barang ────────────────────────────────────────
INSERT INTO barang (sku, nama, kategori_id, satuan, stok, harga, lokasi, min_stok) VALUES
    ('SKU-001', 'Laptop Lenovo ThinkPad', 1, 'unit',  12, 9500000, 'Rak A-1', 3),
    ('SKU-002', 'Monitor LG 24"',         1, 'unit',   8, 2800000, 'Rak A-2', 2),
    ('SKU-003', 'Keyboard Wireless',      1, 'unit',   3,  350000, 'Rak B-1', 5),
    ('SKU-004', 'Mouse Logitech',         1, 'unit',   2,  280000, 'Rak B-2', 5),
    ('SKU-005', 'Buku Tulis A4',          2, 'rim',   50,   45000, 'Rak C-1', 10),
    ('SKU-006', 'Pulpen Pilot G2',        2, 'lusin',  15,  38000, 'Rak C-2', 5),
    ('SKU-007', 'Kursi Kerja Ergonomis',  3, 'unit',   5, 1500000, 'Gudang D', 2),
    ('SKU-008', 'Switch 24-Port',         4, 'unit',   0, 3200000, 'Rak E-1', 2),
    ('SKU-009', 'Toner Printer HP',       5, 'pcs',    7,  420000, 'Rak F-1', 5),
    ('SKU-010', 'Kabel LAN 20m',          4, 'gulung', 20,  85000, 'Rak E-2', 5);

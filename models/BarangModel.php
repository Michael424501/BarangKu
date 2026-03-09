<?php
/**
 * BarangKu - Model: Barang
 * File: models/BarangModel.php
 *
 * Bertanggung jawab atas semua operasi database
 * yang berhubungan dengan tabel `barang`.
 *
 * MODEL hanya boleh berinteraksi dengan DATABASE.
 * Tidak boleh ada logika tampilan (HTML) di sini.
 */

require_once BASE_PATH . '/core/BaseModel.php';

class BarangModel extends BaseModel {
    protected string $table = 'barang';

    /**
     * Ambil semua barang beserta nama kategorinya (JOIN)
     */
    public function getAllWithKategori(): array {
        $sql = "
            SELECT 
                b.*,
                k.nama    AS kategori_nama,
                k.emoji   AS kategori_emoji
            FROM barang b
            LEFT JOIN kategori k ON b.kategori_id = k.id
            ORDER BY b.created_at DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Cari barang berdasarkan keyword (nama, SKU, kategori)
     */
    public function search(string $keyword, string $kategoriId = '', string $statusStok = ''): array {
        $sql = "
            SELECT b.*, k.nama AS kategori_nama, k.emoji AS kategori_emoji
            FROM barang b
            LEFT JOIN kategori k ON b.kategori_id = k.id
            WHERE (b.nama LIKE :kw OR b.sku LIKE :kw OR k.nama LIKE :kw)
        ";
        $params = ['kw' => "%{$keyword}%"];

        if (!empty($kategoriId)) {
            $sql .= " AND b.kategori_id = :kat";
            $params['kat'] = $kategoriId;
        }

        if ($statusStok === 'ok') {
            $sql .= " AND b.stok > b.min_stok";
        } elseif ($statusStok === 'low') {
            $sql .= " AND b.stok > 0 AND b.stok <= b.min_stok";
        } elseif ($statusStok === 'out') {
            $sql .= " AND b.stok = 0";
        }

        $sql .= " ORDER BY b.nama ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Tambah barang baru
     */
    public function create(array $data): int|false {
        $sql = "
            INSERT INTO barang (sku, nama, kategori_id, satuan, stok, harga, lokasi, min_stok, deskripsi)
            VALUES (:sku, :nama, :kategori_id, :satuan, :stok, :harga, :lokasi, :min_stok, :deskripsi)
        ";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            'sku'         => $data['sku'],
            'nama'        => $data['nama'],
            'kategori_id' => $data['kategori_id'],
            'satuan'      => $data['satuan']    ?? 'pcs',
            'stok'        => $data['stok']      ?? 0,
            'harga'       => $data['harga']     ?? 0,
            'lokasi'      => $data['lokasi']    ?? '',
            'min_stok'    => $data['min_stok']  ?? DEFAULT_MIN_STOK,
            'deskripsi'   => $data['deskripsi'] ?? '',
        ]);
        return $ok ? (int) $this->db->lastInsertId() : false;
    }

    /**
     * Update data barang (kecuali stok — stok diubah via transaksi)
     */
    public function update(int $id, array $data): bool {
        $sql = "
            UPDATE barang SET
                sku         = :sku,
                nama        = :nama,
                kategori_id = :kategori_id,
                satuan      = :satuan,
                harga       = :harga,
                lokasi      = :lokasi,
                min_stok    = :min_stok,
                deskripsi   = :deskripsi,
                updated_at  = NOW()
            WHERE id = :id
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'          => $id,
            'sku'         => $data['sku'],
            'nama'        => $data['nama'],
            'kategori_id' => $data['kategori_id'],
            'satuan'      => $data['satuan']    ?? 'pcs',
            'harga'       => $data['harga']     ?? 0,
            'lokasi'      => $data['lokasi']    ?? '',
            'min_stok'    => $data['min_stok']  ?? DEFAULT_MIN_STOK,
            'deskripsi'   => $data['deskripsi'] ?? '',
        ]);
    }

    /**
     * Tambah stok barang (barang masuk)
     */
    public function tambahStok(int $id, int $jumlah): bool {
        $stmt = $this->db->prepare(
            "UPDATE barang SET stok = stok + :jumlah, updated_at = NOW() WHERE id = :id"
        );
        return $stmt->execute(['jumlah' => $jumlah, 'id' => $id]);
    }

    /**
     * Kurangi stok barang (barang keluar)
     * Cek stok cukup terlebih dahulu
     */
    public function kurangiStok(int $id, int $jumlah): bool {
        // Cek stok dulu
        $barang = $this->getById($id);
        if (!$barang || $barang['stok'] < $jumlah) {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE barang SET stok = stok - :jumlah, updated_at = NOW() WHERE id = :id"
        );
        return $stmt->execute(['jumlah' => $jumlah, 'id' => $id]);
    }

    /**
     * Cek apakah SKU sudah ada (untuk validasi duplikat)
     */
    public function skuExists(string $sku, int $excludeId = 0): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM barang WHERE sku = :sku AND id != :id"
        );
        $stmt->execute(['sku' => $sku, 'id' => $excludeId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Statistik ringkasan untuk dashboard
     */
    public function getDashboardStats(): array {
        $stats = $this->db->query("
            SELECT
                COUNT(*)                                        AS total_jenis,
                SUM(stok)                                       AS total_stok,
                SUM(stok * harga)                               AS total_nilai,
                SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END)      AS stok_habis,
                SUM(CASE WHEN stok > 0 AND stok <= min_stok 
                         THEN 1 ELSE 0 END)                     AS stok_rendah
            FROM barang
        ")->fetch();

        return $stats;
    }
}

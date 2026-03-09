<?php
/**
 * BarangKu - Model: Kategori
 * File: models/KategoriModel.php
 */

require_once BASE_PATH . '/core/BaseModel.php';

class KategoriModel extends BaseModel {
    protected string $table = 'kategori';

    /**
     * Ambil semua kategori beserta jumlah barang & total stok
     */
    public function getAllWithStats(): array {
        return $this->db->query("
            SELECT 
                k.*,
                COUNT(b.id)  AS jumlah_barang,
                COALESCE(SUM(b.stok), 0) AS total_stok
            FROM kategori k
            LEFT JOIN barang b ON b.kategori_id = k.id
            GROUP BY k.id
            ORDER BY k.nama ASC
        ")->fetchAll();
    }

    /**
     * Tambah kategori baru
     */
    public function create(array $data): int|false {
        $stmt = $this->db->prepare(
            "INSERT INTO kategori (nama, emoji) VALUES (:nama, :emoji)"
        );
        $ok = $stmt->execute([
            'nama'  => $data['nama'],
            'emoji' => $data['emoji'] ?? '📦',
        ]);
        return $ok ? (int) $this->db->lastInsertId() : false;
    }

    /**
     * Update kategori
     */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE kategori SET nama = :nama, emoji = :emoji WHERE id = :id"
        );
        return $stmt->execute([
            'id'    => $id,
            'nama'  => $data['nama'],
            'emoji' => $data['emoji'] ?? '📦',
        ]);
    }
}

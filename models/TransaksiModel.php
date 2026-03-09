<?php
/**
 * BarangKu - Model: Transaksi
 * File: models/TransaksiModel.php
 *
 * Mengelola tabel `transaksi` untuk barang masuk & keluar.
 */

require_once BASE_PATH . '/core/BaseModel.php';

class TransaksiModel extends BaseModel {
    protected string $table = 'transaksi';

    /**
     * Ambil semua transaksi beserta nama barang (JOIN)
     */
    public function getAllWithBarang(string $tipe = '', string $keyword = ''): array {
        $sql = "
            SELECT t.*, b.nama AS nama_barang, b.sku, b.satuan
            FROM transaksi t
            JOIN barang b ON t.barang_id = b.id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($tipe)) {
            $sql .= " AND t.tipe = :tipe";
            $params['tipe'] = $tipe;
        }
        if (!empty($keyword)) {
            $sql .= " AND (b.nama LIKE :kw OR b.sku LIKE :kw)";
            $params['kw'] = "%{$keyword}%";
        }

        $sql .= " ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Rekam transaksi baru (masuk atau keluar)
     * Gunakan transaksi DB agar atomik (update stok + insert transaksi bersamaan)
     */
    public function create(array $data): int|false {
        $this->db->beginTransaction();

        try {
            // Insert transaksi
            $stmt = $this->db->prepare("
                INSERT INTO transaksi 
                    (barang_id, tipe, jumlah, harga_satuan, pihak, keterangan)
                VALUES 
                    (:barang_id, :tipe, :jumlah, :harga_satuan, :pihak, :keterangan)
            ");
            $stmt->execute([
                'barang_id'    => $data['barang_id'],
                'tipe'         => $data['tipe'],       // 'masuk' atau 'keluar'
                'jumlah'       => $data['jumlah'],
                'harga_satuan' => $data['harga_satuan'] ?? 0,
                'pihak'        => $data['pihak']        ?? '',   // supplier / tujuan
                'keterangan'   => $data['keterangan']   ?? '',
            ]);

            $trxId = (int) $this->db->lastInsertId();

            // Update stok barang
            require_once BASE_PATH . '/models/BarangModel.php';
            $barangModel = new BarangModel();

            if ($data['tipe'] === 'masuk') {
                $ok = $barangModel->tambahStok($data['barang_id'], $data['jumlah']);
            } else {
                $ok = $barangModel->kurangiStok($data['barang_id'], $data['jumlah']);
            }

            if (!$ok) {
                throw new Exception('Gagal mengupdate stok barang.');
            }

            $this->db->commit();
            return $trxId;

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log('Transaksi Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Statistik transaksi hari ini
     */
    public function getTodayCount(): int {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM transaksi WHERE DATE(created_at) = CURDATE()"
        );
        return (int) $stmt->fetchColumn();
    }

    /**
     * Total barang masuk/keluar (untuk laporan)
     */
    public function getSummary(): array {
        return $this->db->query("
            SELECT
                SUM(CASE WHEN tipe = 'masuk'  THEN jumlah ELSE 0 END) AS total_masuk,
                SUM(CASE WHEN tipe = 'keluar' THEN jumlah ELSE 0 END) AS total_keluar,
                SUM(CASE WHEN tipe = 'masuk'  THEN jumlah * harga_satuan ELSE 0 END) AS nilai_masuk,
                SUM(CASE WHEN tipe = 'keluar' THEN jumlah * harga_satuan ELSE 0 END) AS nilai_keluar
            FROM transaksi
        ")->fetch();
    }
}

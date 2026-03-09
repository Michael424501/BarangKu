<?php
/**
 * BarangKu - Base Model
 * File: core/BaseModel.php
 *
 * Kelas induk untuk semua Model.
 * Menyediakan akses ke database dan utilitas query umum.
 */

require_once BASE_PATH . '/config/database.php';

abstract class BaseModel {
    protected PDO $db;
    protected string $table = '';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Ambil semua data dari tabel
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Ambil satu data berdasarkan ID
     */
    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Hapus data berdasarkan ID
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Hitung total baris
     */
    public function count(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        return (int) $stmt->fetchColumn();
    }

    /**
     * Ambil data dengan pagination
     */
    public function paginate(int $page = 1, int $perPage = ITEMS_PER_PAGE): array {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT ? OFFSET ?"
        );
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll();
    }
}

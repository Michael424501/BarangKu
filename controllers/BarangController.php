<?php
/**
 * BarangKu - Controller: Barang
 * File: controllers/BarangController.php
 *
 * CONTROLLER adalah jembatan antara Model dan View.
 * Menerima request → validasi → panggil Model → kirim response ke View/JSON.
 *
 * Controller TIDAK boleh langsung query database.
 * Semua operasi DB dilakukan melalui Model.
 */

require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/models/BarangModel.php';
require_once BASE_PATH . '/models/KategoriModel.php';

class BarangController extends BaseController {
    private BarangModel   $barangModel;
    private KategoriModel $kategoriModel;

    public function __construct() {
        $this->barangModel   = new BarangModel();
        $this->kategoriModel = new KategoriModel();
    }

    // ──────────────────────────────────────────────
    //  GET /barang — Ambil semua barang (dengan filter)
    // ──────────────────────────────────────────────
    public function index(): void {
        $keyword    = $_GET['q']       ?? '';
        $kategoriId = $_GET['kat']     ?? '';
        $statusStok = $_GET['status']  ?? '';

        if ($keyword || $kategoriId || $statusStok) {
            $data = $this->barangModel->search($keyword, $kategoriId, $statusStok);
        } else {
            $data = $this->barangModel->getAllWithKategori();
        }

        $this->success($data, 'Data barang berhasil diambil.');
    }

    // ──────────────────────────────────────────────
    //  GET /barang/detail?id=X
    // ──────────────────────────────────────────────
    public function detail(): void {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) {
            $this->error('ID tidak valid.');
            return;
        }

        $barang = $this->barangModel->getById($id);
        if (!$barang) {
            $this->error('Barang tidak ditemukan.', 404);
            return;
        }

        $this->success($barang);
    }

    // ──────────────────────────────────────────────
    //  POST /barang — Tambah barang baru
    // ──────────────────────────────────────────────
    public function store(): void {
        $body = $this->getRequestBody();

        // Validasi field wajib
        if (!$this->validate($body, ['sku', 'nama', 'kategori_id'])) return;

        // Cek duplikat SKU
        if ($this->barangModel->skuExists($body['sku'])) {
            $this->error("SKU '{$body['sku']}' sudah digunakan.");
            return;
        }

        $id = $this->barangModel->create($body);
        if ($id) {
            $barang = $this->barangModel->getById($id);
            $this->success($barang, 'Barang berhasil ditambahkan.');
        } else {
            $this->error('Gagal menambahkan barang.', 500);
        }
    }

    // ──────────────────────────────────────────────
    //  POST /barang/update — Update data barang
    // ──────────────────────────────────────────────
    public function update(): void {
        $body = $this->getRequestBody();
        $id   = (int) ($body['id'] ?? 0);

        if (!$id) { $this->error('ID tidak valid.'); return; }
        if (!$this->validate($body, ['sku', 'nama', 'kategori_id'])) return;

        // Cek SKU duplikat (exclude diri sendiri)
        if ($this->barangModel->skuExists($body['sku'], $id)) {
            $this->error("SKU '{$body['sku']}' sudah digunakan barang lain.");
            return;
        }

        $ok = $this->barangModel->update($id, $body);
        if ($ok) {
            $this->success($this->barangModel->getById($id), 'Barang berhasil diperbarui.');
        } else {
            $this->error('Gagal memperbarui barang.', 500);
        }
    }

    // ──────────────────────────────────────────────
    //  DELETE /barang?id=X
    // ──────────────────────────────────────────────
    public function destroy(): void {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) { $this->error('ID tidak valid.'); return; }

        if ($this->barangModel->delete($id)) {
            $this->success(null, 'Barang berhasil dihapus.');
        } else {
            $this->error('Gagal menghapus barang.', 500);
        }
    }

    // ──────────────────────────────────────────────
    //  GET /barang/stats — Statistik dashboard
    // ──────────────────────────────────────────────
    public function stats(): void {
        $this->success($this->barangModel->getDashboardStats());
    }
}

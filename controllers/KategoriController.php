<?php
/**
 * BarangKu - Controller: Kategori
 * File: controllers/KategoriController.php
 */

require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/models/KategoriModel.php';

class KategoriController extends BaseController {
    private KategoriModel $model;

    public function __construct() {
        $this->model = new KategoriModel();
    }

    // GET /kategori
    public function index(): void {
        $data = $this->model->getAllWithStats();
        $this->success($data);
    }

    // POST /kategori
    public function store(): void {
        $body = $this->getRequestBody();
        if (!$this->validate($body, ['nama'])) return;

        $id = $this->model->create($body);
        $id
            ? $this->success($this->model->getById($id), 'Kategori berhasil ditambahkan.')
            : $this->error('Gagal menambahkan kategori.', 500);
    }

    // POST /kategori/update
    public function update(): void {
        $body = $this->getRequestBody();
        $id   = (int) ($body['id'] ?? 0);
        if (!$id) { $this->error('ID tidak valid.'); return; }
        if (!$this->validate($body, ['nama'])) return;

        $this->model->update($id, $body)
            ? $this->success($this->model->getById($id), 'Kategori berhasil diperbarui.')
            : $this->error('Gagal memperbarui kategori.', 500);
    }

    // DELETE /kategori?id=X
    public function destroy(): void {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) { $this->error('ID tidak valid.'); return; }

        $this->model->delete($id)
            ? $this->success(null, 'Kategori berhasil dihapus.')
            : $this->error('Gagal menghapus kategori.', 500);
    }
}

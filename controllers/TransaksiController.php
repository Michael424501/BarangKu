<?php
/**
 * BarangKu - Controller: Transaksi
 * File: controllers/TransaksiController.php
 */

require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/models/TransaksiModel.php';

class TransaksiController extends BaseController {
    private TransaksiModel $model;

    public function __construct() {
        $this->model = new TransaksiModel();
    }

    // GET /transaksi
    public function index(): void {
        $tipe    = $_GET['tipe']    ?? '';
        $keyword = $_GET['q']       ?? '';
        $data    = $this->model->getAllWithBarang($tipe, $keyword);
        $this->success($data);
    }

    // POST /transaksi — Proses barang masuk atau keluar
    public function store(): void {
        $body = $this->getRequestBody();
        if (!$this->validate($body, ['barang_id', 'tipe', 'jumlah'])) return;

        if (!in_array($body['tipe'], ['masuk', 'keluar'])) {
            $this->error("Tipe transaksi harus 'masuk' atau 'keluar'.");
            return;
        }

        if ((int)$body['jumlah'] <= 0) {
            $this->error('Jumlah harus lebih dari 0.');
            return;
        }

        $id = $this->model->create($body);
        $id
            ? $this->success(['id' => $id], 'Transaksi berhasil diproses.')
            : $this->error('Gagal memproses transaksi. Cek stok barang.', 422);
    }

    // GET /transaksi/summary
    public function summary(): void {
        $data = $this->model->getSummary();
        $data['trx_hari_ini'] = $this->model->getTodayCount();
        $this->success($data);
    }
}

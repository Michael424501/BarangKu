<?php
/**
 * BarangKu - Base Controller
 * File: core/BaseController.php
 *
 * Kelas induk untuk semua Controller.
 * Menyediakan metode utilitas untuk response JSON dan render View.
 */

abstract class BaseController {

    /**
     * Kirim response JSON ke client
     */
    protected function jsonResponse(mixed $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Response sukses
     */
    protected function success(mixed $data = null, string $message = 'Berhasil'): void {
        $this->jsonResponse([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ]);
    }

    /**
     * Response error
     */
    protected function error(string $message = 'Terjadi kesalahan', int $code = 400): void {
        $this->jsonResponse([
            'status'  => 'error',
            'message' => $message,
        ], $code);
    }

    /**
     * Ambil body request JSON (dari fetch/axios)
     */
    protected function getRequestBody(): array {
        $raw = file_get_contents('php://input');
        return json_decode($raw, true) ?? [];
    }

    /**
     * Validasi field yang wajib diisi
     * @param array $data   - data yang masuk
     * @param array $fields - field yang wajib ada
     */
    protected function validate(array $data, array $fields): bool {
        foreach ($fields as $field) {
            if (empty($data[$field])) {
                $this->error("Field '{$field}' wajib diisi.");
                return false;
            }
        }
        return true;
    }

    /**
     * Render file view HTML
     */
    protected function render(string $view, array $data = []): void {
        extract($data);
        $viewFile = BASE_PATH . "/views/pages/{$view}.php";
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            $this->error("View '{$view}' tidak ditemukan.", 404);
        }
    }
}

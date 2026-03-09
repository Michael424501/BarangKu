<?php
/**
 * BarangKu - Controller: Page (Halaman HTML)
 * File: controllers/PageController.php
 *
 * Khusus melayani request GET halaman utama (SPA).
 * Merender file HTML view.
 */

require_once BASE_PATH . '/core/BaseController.php';

class PageController extends BaseController {
    public function index(): void {
        $this->render('index');
    }
}

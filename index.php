<?php
/**
 * BarangKu - Entry Point / Front Controller
 * File: index.php
 *
 * Semua request masuk melalui file ini.
 * index.php → Router → Controller → Model → Response
 *
 * Struktur URL API:
 *   GET    /barang              → BarangController::index()
 *   GET    /barang/detail?id=X  → BarangController::detail()
 *   POST   /barang              → BarangController::store()
 *   POST   /barang/update       → BarangController::update()
 *   DELETE /barang?id=X         → BarangController::destroy()
 *   GET    /barang/stats        → BarangController::stats()
 *
 *   GET    /kategori            → KategoriController::index()
 *   POST   /kategori            → KategoriController::store()
 *   POST   /kategori/update     → KategoriController::update()
 *   DELETE /kategori?id=X       → KategoriController::destroy()
 *
 *   GET    /transaksi           → TransaksiController::index()
 *   POST   /transaksi           → TransaksiController::store()
 *   GET    /transaksi/summary   → TransaksiController::summary()
 */

// ── Bootstrap ────────────────────────────────────────
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Router.php';

// ── Registrasi Route ─────────────────────────────────
$router = new Router();

// — Barang —
$router->get('/barang',         'BarangController', 'index');
$router->get('/barang/detail',  'BarangController', 'detail');
$router->get('/barang/stats',   'BarangController', 'stats');
$router->post('/barang',        'BarangController', 'store');
$router->post('/barang/update', 'BarangController', 'update');
$router->delete('/barang',      'BarangController', 'destroy');

// — Kategori —
$router->get('/kategori',          'KategoriController', 'index');
$router->post('/kategori',         'KategoriController', 'store');
$router->post('/kategori/update',  'KategoriController', 'update');
$router->delete('/kategori',       'KategoriController', 'destroy');

// — Transaksi —
$router->get('/transaksi',          'TransaksiController', 'index');
$router->post('/transaksi',         'TransaksiController', 'store');
$router->get('/transaksi/summary',  'TransaksiController', 'summary');

// — Halaman utama (SPA) —
$router->get('/', 'PageController', 'index');

// ── Dispatch ─────────────────────────────────────────
$router->dispatch();

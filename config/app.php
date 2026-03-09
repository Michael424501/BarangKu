<?php

define('APP_NAME',    'BarangKu');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    'http://localhost/barangku');
define('BASE_PATH',   __DIR__ . '/..');
define('DEFAULT_MIN_STOK', 5);
define('ITEMS_PER_PAGE', 10);
date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

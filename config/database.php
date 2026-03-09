<?php
/**
 * BarangKu - Konfigurasi Koneksi Database MySQL
 * File: config/database.php
 * 
 * Berisi konfigurasi koneksi ke database MySQL
 * menggunakan PDO (PHP Data Objects) untuk keamanan
 * dan kemudahan portabilitas.
 */

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'barangku_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

class Database {
    private static ?Database $instance = null;
    private ?PDO $connection = null;

    // Konstruktor private → Singleton Pattern
    private function __construct() {}

    /**
     * Singleton: hanya ada 1 instance koneksi
     */
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Mendapatkan koneksi PDO ke MySQL
     * Lazy connection: koneksi dibuat hanya saat dibutuhkan
     */
    public function getConnection(): PDO {
        if ($this->connection === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Jangan expose error detail ke client
                error_log('Database Connection Error: ' . $e->getMessage());
                http_response_code(500);
                die(json_encode([
                    'status'  => 'error',
                    'message' => 'Koneksi database gagal. Hubungi administrator.'
                ]));
            }
        }

        return $this->connection;
    }

    /**
     * Menutup koneksi database
     */
    public function closeConnection(): void {
        $this->connection = null;
    }

    // Cegah clone & unserialize (Singleton)
    public function __clone() {}
    public function __wakeup() {}
}

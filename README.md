# BarangKu — Sistem Manajemen Inventaris
## Arsitektur MVC dengan PHP + MySQL + Vanilla JS

---

## 📁 Struktur Folder

```
barangku/
│
├── index.php                   ← Entry Point / Front Controller
├── .htaccess                   ← URL Rewriting (Apache)
│
├── config/
│   ├── app.php                 ← Konfigurasi aplikasi (konstanta, timezone)
│   ├── database.php            ← Koneksi MySQL (PDO, Singleton)
│   └── schema.sql              ← Skema & data awal database
│
├── core/
│   ├── Router.php              ← Router (mencocokkan URL ke Controller)
│   ├── BaseModel.php           ← Abstract base class untuk semua Model
│   └── BaseController.php      ← Abstract base class untuk semua Controller
│
├── models/                     ← ★ MODEL (logika database)
│   ├── BarangModel.php
│   ├── KategoriModel.php
│   └── TransaksiModel.php
│
├── controllers/                ← ★ CONTROLLER (jembatan Model ↔ View)
│   ├── PageController.php
│   ├── BarangController.php
│   ├── KategoriController.php
│   └── TransaksiController.php
│
└── views/                      ← ★ VIEW (tampilan)
    ├── pages/
    │   └── index.php           ← Halaman utama HTML (SPA shell)
    └── assets/
        ├── css/
        │   └── style.css       ← Semua style CSS
        └── js/
            ├── api.js          ← Komunikasi HTTP ke backend (Fetch API)
            ├── ui.js           ← Utilitas tampilan (toast, modal, format)
            └── app.js          ← Logika tiap halaman (dashboard, barang, dll)
```

---

## 🔄 Alur MVC

```
Browser → index.php → Router → Controller → Model → Database (MySQL)
                                    ↓
                              View (JSON/HTML)
                                    ↓
                              Browser (JS render)
```

### Penjelasan Lengkap:

1. **Browser** mengirim request (misal: `GET /barangku/barang`)
2. **`.htaccess`** meneruskan semua request ke `index.php`
3. **`index.php`** (Front Controller) mendaftarkan routes lalu memanggil `Router::dispatch()`
4. **`Router`** mencocokkan URL dengan route yang terdaftar → memanggil method Controller yang sesuai
5. **`Controller`** menerima request, memvalidasi input, memanggil **`Model`**
6. **`Model`** mengeksekusi query ke **MySQL** via PDO, mengembalikan data
7. **`Controller`** mengirim data sebagai **JSON response**
8. **`api.js`** (frontend) menerima JSON, meneruskan ke **`app.js`**
9. **`app.js`** merender data ke elemen HTML di **`index.php`**

---

## 🗄️ Endpoint API

| Method | URL                    | Controller             | Fungsi                        |
|--------|------------------------|------------------------|-------------------------------|
| GET    | `/barang`              | BarangController@index | Ambil semua barang            |
| GET    | `/barang/detail?id=X`  | BarangController@detail| Ambil 1 barang                |
| GET    | `/barang/stats`        | BarangController@stats | Statistik dashboard           |
| POST   | `/barang`              | BarangController@store | Tambah barang baru            |
| POST   | `/barang/update`       | BarangController@update| Update data barang            |
| DELETE | `/barang?id=X`         | BarangController@destroy| Hapus barang                 |
| GET    | `/kategori`            | KategoriController     | Ambil semua kategori          |
| POST   | `/kategori`            | KategoriController     | Tambah kategori               |
| GET    | `/transaksi`           | TransaksiController    | Ambil semua transaksi         |
| POST   | `/transaksi`           | TransaksiController    | Proses transaksi masuk/keluar |
| GET    | `/transaksi/summary`   | TransaksiController    | Ringkasan statistik           |

---

## ⚙️ Cara Instalasi

### 1. Persiapan Server
- PHP >= 8.0
- MySQL >= 5.7 atau MariaDB
- Apache dengan `mod_rewrite` aktif

### 2. Setup Database
```bash
mysql -u root -p < config/schema.sql
```

### 3. Konfigurasi Koneksi
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'barangku_db');
define('DB_USER', 'root');
define('DB_PASS', 'password_anda');
```

### 4. Tempatkan di Server
Letakkan folder `barangku/` di dalam `htdocs/` (XAMPP) atau `www/` (WAMP).

### 5. Akses Aplikasi
```
http://localhost/barangku/
```

---

## 🧩 Konsep OOP yang Diterapkan

| Konsep         | Implementasi                                      |
|----------------|---------------------------------------------------|
| **Class**      | `BaseModel`, `BarangModel`, `Transaksi`, dll       |
| **Inheritance**| `BarangModel extends BaseModel`                   |
| **Abstraction**| `BaseModel`, `BaseController` (abstract)          |
| **Encapsulation** | Private `$connection` di Database class        |
| **Singleton**  | `Database::getInstance()`                         |
| **Polymorphism** | Response JSON dari semua controller seragam     |
| **Namespace**  | Setiap layer (Model/Controller/Core) terpisah     |
| **Interface**  | Koneksi DB via PDO (interface standar PHP)        |

---

## 📋 Ketentuan Ujian yang Terpenuhi

- ✅ **a.** Sesuai rancangan MVC
- ✅ **b.** Coding guidelines PHP PSR-4
- ✅ **c.** Input form + output tabel/JSON
- ✅ **d.** Tipe data, percabangan (`if/else`), pengulangan (`foreach`, `array_map`)
- ✅ **e.** Prosedur/fungsi/method di semua class
- ✅ **f.** Array digunakan di semua operasi data
- ✅ **g.** Penyimpanan & pembacaan data via MySQL
- ✅ **h.** Hak akses (private/public), properties, inheritance, PDO interface
- ✅ **i.** 2+ namespace: `core/`, `models/`, `controllers/`, `views/`
- ✅ **j.** Library eksternal: PDO (bawaan PHP), Google Fonts
- ✅ **k.** Basis data MySQL dengan schema lengkap
- ✅ **l.** Komentar dokumentasi di setiap file

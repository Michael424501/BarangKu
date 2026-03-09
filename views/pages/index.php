<!DOCTYPE html>
<html lang="id">
<head>
<!--
    BarangKu - Main View (SPA Shell)
    File: views/pages/index.php

    File HTML ini hanya berisi STRUKTUR (kerangka) halaman.
    Tidak ada logika bisnis di sini.
    Semua data diisi secara dinamis oleh JavaScript (app.js).
-->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BarangKu — Manajemen Inventaris</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800
&family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<!-- Stylesheet terpisah -->
<link rel="stylesheet" href="/barangku/views/assets/css/style.css">
</head>
<body>

<div class="app">

  <!-- ============================================================
       SIDEBAR
  ============================================================ -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-mark">Barang<span>Ku</span></div>
      <div class="logo-sub">Sistem Manajemen Inventaris</div>
    </div>

    <nav class="nav">
      <div style="margin-bottom:24px;">
        <div class="nav-label">Utama</div>
        <div class="nav-item" data-page="dashboard" onclick="navigate('dashboard')">
          <span class="icon">📊</span> Dashboard
        </div>
        <div class="nav-item" data-page="barang" onclick="navigate('barang')">
          <span class="icon">📦</span> Data Barang
        </div>
        <div class="nav-item" data-page="kategori" onclick="navigate('kategori')">
          <span class="icon">🏷️</span> Kategori
        </div>
      </div>

      <div style="margin-bottom:24px;">
        <div class="nav-label">Transaksi</div>
        <div class="nav-item" data-page="masuk" onclick="navigate('masuk')">
          <span class="icon">⬇️</span> Barang Masuk
        </div>
        <div class="nav-item" data-page="keluar" onclick="navigate('keluar')">
          <span class="icon">⬆️</span> Barang Keluar
        </div>
        <div class="nav-item" data-page="riwayat" onclick="navigate('riwayat')">
          <span class="icon">📋</span> Riwayat Transaksi
        </div>
      </div>

      <div>
        <div class="nav-label">Analitik</div>
        <div class="nav-item" data-page="laporan" onclick="navigate('laporan')">
          <span class="icon">📈</span> Laporan
        </div>
      </div>
    </nav>

    <div style="padding:16px 20px;border-top:1px solid var(--border);font-size:12px;color:var(--muted);">
      <strong style="display:block;color:var(--text);font-size:13px;margin-bottom:2px;">Admin</strong>
      <span id="sidebar-time"></span>
    </div>
  </aside>

  <!-- ============================================================
       MAIN CONTENT
  ============================================================ -->
  <main class="main">
    <div class="topbar">
      <div class="topbar-title" id="page-title">Dashboard</div>
      <div class="topbar-actions" id="topbar-actions"></div>
    </div>

    <div class="content">

      <!-- ──────────────────────────────────────
           PAGE: DASHBOARD
      ────────────────────────────────────── -->
      <div class="page" id="page-dashboard">
        <div class="stats-grid">
          <div class="stat-card" style="--card-accent:var(--accent)">
            <div class="stat-icon">📦</div>
            <div class="stat-label">Total Jenis Barang</div>
            <div class="stat-value" id="stat-total-items">—</div>
            <div class="stat-sub">SKU terdaftar</div>
          </div>
          <div class="stat-card" style="--card-accent:var(--green)">
            <div class="stat-icon">🏪</div>
            <div class="stat-label">Total Stok</div>
            <div class="stat-value" id="stat-total-stock">—</div>
            <div class="stat-sub">unit tersedia</div>
          </div>
          <div class="stat-card" style="--card-accent:var(--red)">
            <div class="stat-icon">⚠️</div>
            <div class="stat-label">Stok Bermasalah</div>
            <div class="stat-value" id="stat-low-stock">—</div>
            <div class="stat-sub">perlu perhatian</div>
          </div>
          <div class="stat-card" style="--card-accent:#a78bfa">
            <div class="stat-icon">📋</div>
            <div class="stat-label">Transaksi Hari Ini</div>
            <div class="stat-value" id="stat-trx-today">—</div>
            <div class="stat-sub">transaksi</div>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:20px;">
          <div class="panel">
            <div class="panel-title">📜 Aktivitas Terbaru</div>
            <div id="activity-list" style="display:flex;flex-direction:column;gap:10px;max-height:280px;overflow-y:auto;">
              <div class="loading"><div class="spinner"></div></div>
            </div>
          </div>
          <div class="panel">
            <div class="panel-title">⚠️ Stok Kritis</div>
            <div id="low-stock-list" style="display:flex;flex-direction:column;gap:10px;">
              <div class="loading"><div class="spinner"></div></div>
            </div>
          </div>
        </div>
      </div>

      <!-- ──────────────────────────────────────
           PAGE: DATA BARANG
      ────────────────────────────────────── -->
      <div class="page" id="page-barang">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;gap:12px;flex-wrap:wrap;">
          <div class="search-box">
            <span>🔍</span>
            <input type="text" placeholder="Cari nama, SKU, atau kategori..." id="search-barang" oninput="renderBarangTable()">
          </div>
          <select class="form-select" id="filter-kategori" onchange="renderBarangTable()" style="width:auto">
            <option value="">Semua Kategori</option>
          </select>
          <select class="form-select" id="filter-stok" onchange="renderBarangTable()" style="width:auto">
            <option value="">Semua Stok</option>
            <option value="ok">Stok Aman</option>
            <option value="low">Stok Rendah</option>
            <option value="out">Habis</option>
          </select>
          <button class="btn btn-primary" onclick="openModal('modal-tambah-barang');document.getElementById('modal-barang-title').textContent='➕ Tambah Barang Baru'">
            ➕ Tambah Barang
          </button>
        </div>

        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th onclick="sortTable('sku')">SKU ↕</th>
                <th onclick="sortTable('nama')">Nama Barang ↕</th>
                <th>Kategori</th>
                <th onclick="sortTable('stok')">Stok ↕</th>
                <th onclick="sortTable('harga')">Harga ↕</th>
                <th>Nilai Stok</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="tbody-barang">
              <tr><td colspan="8"><div class="loading"><div class="spinner"></div></div></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ──────────────────────────────────────
           PAGE: KATEGORI
      ────────────────────────────────────── -->
      <div class="page" id="page-kategori">
        <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
          <button class="btn btn-primary" onclick="openModal('modal-tambah-kategori')">➕ Tambah Kategori</button>
        </div>
        <div id="category-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">
          <div class="loading"><div class="spinner"></div></div>
        </div>
      </div>

      <!-- ──────────────────────────────────────
           PAGE: BARANG MASUK
      ────────────────────────────────────── -->
      <div class="page" id="page-masuk">
        <div class="panel" style="margin-bottom:24px;">
          <div class="panel-title">⬇️ Form Penerimaan Barang</div>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Pilih Barang</label>
              <select class="form-select" id="masuk-barang"><option value="">-- Pilih Barang --</option></select>
            </div>
            <div class="form-group">
              <label class="form-label">Jumlah Masuk</label>
              <input type="number" class="form-input" id="masuk-jumlah" min="1" placeholder="0">
            </div>
            <div class="form-group">
              <label class="form-label">Supplier</label>
              <input type="text" class="form-input" id="masuk-supplier" placeholder="Nama supplier">
            </div>
            <div class="form-group">
              <label class="form-label">Harga Beli Satuan (Rp)</label>
              <input type="number" class="form-input" id="masuk-harga" min="0" placeholder="0">
            </div>
            <div class="form-group full">
              <label class="form-label">Keterangan</label>
              <input type="text" class="form-input" id="masuk-ket" placeholder="Opsional">
            </div>
          </div>
          <div style="margin-top:14px;display:flex;gap:10px;">
            <button class="btn btn-primary" onclick="prosesBarangMasuk()">✅ Proses</button>
          </div>
        </div>
        <div class="panel-title" style="margin-bottom:12px;">📋 Riwayat Barang Masuk</div>
        <div class="table-wrapper">
          <table class="data-table">
            <thead><tr><th>Tanggal</th><th>SKU</th><th>Nama Barang</th><th>Jumlah</th><th>Supplier</th><th>Total Nilai</th><th>Keterangan</th></tr></thead>
            <tbody id="tbody-masuk"></tbody>
          </table>
        </div>
      </div>

      <!-- ──────────────────────────────────────
           PAGE: BARANG KELUAR
      ────────────────────────────────────── -->
      <div class="page" id="page-keluar">
        <div class="panel" style="margin-bottom:24px;">
          <div class="panel-title">⬆️ Form Pengeluaran Barang</div>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Pilih Barang</label>
              <select class="form-select" id="keluar-barang" onchange="updateStokInfo()"><option value="">-- Pilih Barang --</option></select>
            </div>
            <div class="form-group">
              <label class="form-label">Stok Tersedia</label>
              <input type="text" class="form-input" id="keluar-stok-info" readonly placeholder="-" style="color:var(--green)">
            </div>
            <div class="form-group">
              <label class="form-label">Jumlah Keluar</label>
              <input type="number" class="form-input" id="keluar-jumlah" min="1" placeholder="0">
            </div>
            <div class="form-group">
              <label class="form-label">Tujuan / Penerima</label>
              <input type="text" class="form-input" id="keluar-tujuan" placeholder="Nama departemen / penerima">
            </div>
            <div class="form-group full">
              <label class="form-label">Keterangan</label>
              <input type="text" class="form-input" id="keluar-ket" placeholder="Opsional">
            </div>
          </div>
          <div style="margin-top:14px;display:flex;gap:10px;">
            <button class="btn btn-primary" onclick="prosesBarangKeluar()">✅ Proses</button>
          </div>
        </div>
        <div class="panel-title" style="margin-bottom:12px;">📋 Riwayat Barang Keluar</div>
        <div class="table-wrapper">
          <table class="data-table">
            <thead><tr><th>Tanggal</th><th>SKU</th><th>Nama Barang</th><th>Jumlah</th><th>Tujuan</th><th>Total Nilai</th><th>Keterangan</th></tr></thead>
            <tbody id="tbody-keluar"></tbody>
          </table>
        </div>
      </div>

      <!-- ──────────────────────────────────────
           PAGE: RIWAYAT
      ────────────────────────────────────── -->
      <div class="page" id="page-riwayat">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap;">
          <div class="search-box">
            <span>🔍</span>
            <input type="text" placeholder="Cari transaksi..." id="search-riwayat" oninput="loadRiwayat()">
          </div>
          <select class="form-select" id="filter-tipe" onchange="loadRiwayat()" style="width:auto">
            <option value="">Semua Tipe</option>
            <option value="masuk">Masuk</option>
            <option value="keluar">Keluar</option>
          </select>
        </div>
        <div class="table-wrapper">
          <table class="data-table">
            <thead><tr><th>Tanggal & Waktu</th><th>Tipe</th><th>SKU</th><th>Nama Barang</th><th>Jumlah</th><th>Pihak</th><th>Nilai</th><th>Keterangan</th></tr></thead>
            <tbody id="tbody-riwayat"></tbody>
          </table>
        </div>
      </div>

      <!-- ──────────────────────────────────────
           PAGE: LAPORAN
      ────────────────────────────────────── -->
      <div class="page" id="page-laporan">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
          <div class="panel" style="text-align:center">
            <div style="font-size:12px;color:var(--muted)">Total Nilai Inventaris</div>
            <div id="rep-nilai" style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:var(--accent);margin:8px 0 4px">—</div>
          </div>
          <div class="panel" style="text-align:center">
            <div style="font-size:12px;color:var(--muted)">Total Barang Masuk</div>
            <div id="rep-masuk" style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:var(--green);margin:8px 0 4px">—</div>
          </div>
          <div class="panel" style="text-align:center">
            <div style="font-size:12px;color:var(--muted)">Total Barang Keluar</div>
            <div id="rep-keluar" style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:var(--red);margin:8px 0 4px">—</div>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
          <div class="panel">
            <div class="panel-title">📊 Stok per Kategori</div>
            <div id="chart-kategori"></div>
          </div>
          <div class="panel">
            <div class="panel-title">🏆 Top 5 Barang Terbanyak</div>
            <div id="chart-top-barang"></div>
          </div>
        </div>
      </div>

    </div><!-- /content -->
  </main>
</div><!-- /app -->

<!-- ============================================================
     MODAL: TAMBAH / EDIT BARANG
============================================================ -->
<div class="modal-overlay" id="modal-tambah-barang">
  <div class="modal">
    <div class="modal-title" id="modal-barang-title">➕ Tambah Barang Baru</div>
    <div class="form-grid">
      <div class="form-group"><label class="form-label">SKU*</label><input type="text" class="form-input" id="f-sku" placeholder="SKU-001"></div>
      <div class="form-group"><label class="form-label">Nama Barang*</label><input type="text" class="form-input" id="f-nama" placeholder="Nama lengkap"></div>
      <div class="form-group"><label class="form-label">Kategori*</label><select class="form-select" id="f-kategori"><option value="">-- Pilih --</option></select></div>
      <div class="form-group"><label class="form-label">Satuan</label><input type="text" class="form-input" id="f-satuan" placeholder="pcs, kg, box..."></div>
      <div class="form-group"><label class="form-label">Stok Awal</label><input type="number" class="form-input" id="f-stok" min="0" placeholder="0"></div>
      <div class="form-group"><label class="form-label">Harga Satuan (Rp)</label><input type="number" class="form-input" id="f-harga" min="0" placeholder="0"></div>
      <div class="form-group"><label class="form-label">Lokasi</label><input type="text" class="form-input" id="f-lokasi" placeholder="Rak A-1"></div>
      <div class="form-group"><label class="form-label">Stok Minimum</label><input type="number" class="form-input" id="f-min-stok" min="0" placeholder="5"></div>
      <div class="form-group full"><label class="form-label">Deskripsi</label><textarea class="form-textarea" id="f-deskripsi" placeholder="Deskripsi barang (opsional)"></textarea></div>
    </div>
    <input type="hidden" id="f-id">
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-tambah-barang')">Batal</button>
      <button class="btn btn-primary" onclick="simpanBarang()">💾 Simpan</button>
    </div>
  </div>
</div>

<!-- MODAL: DETAIL BARANG -->
<div class="modal-overlay" id="modal-detail-barang">
  <div class="modal">
    <div class="modal-title">📦 Detail Barang</div>
    <div id="detail-content"></div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-detail-barang')">Tutup</button>
    </div>
  </div>
</div>

<!-- MODAL: TAMBAH KATEGORI -->
<div class="modal-overlay" id="modal-tambah-kategori">
  <div class="modal" style="max-width:360px;">
    <div class="modal-title">🏷️ Tambah Kategori</div>
    <div class="form-group" style="margin-bottom:12px;">
      <label class="form-label">Nama Kategori</label>
      <input type="text" class="form-input" id="f-kat-nama" placeholder="Elektronik">
    </div>
    <div class="form-group">
      <label class="form-label">Emoji Ikon</label>
      <input type="text" class="form-input" id="f-kat-emoji" placeholder="💻" maxlength="4">
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-tambah-kategori')">Batal</button>
      <button class="btn btn-primary" onclick="simpanKategori()">💾 Simpan</button>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toast-container"></div>

<!-- ============================================================
     JAVASCRIPT — urutan load penting!
     1. api.js      → koneksi ke backend
     2. ui.js       → utilitas tampilan
     3. app.js      → logika halaman
============================================================ -->
<script src="/barangku/views/assets/js/api.js"></script>
<script src="/barangku/views/assets/js/ui.js"></script>
<script src="/barangku/views/assets/js/app.js"></script>

</body>
</html>

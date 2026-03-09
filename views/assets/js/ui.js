/**
 * BarangKu - UI Utilities
 * File: views/assets/js/ui.js
 *
 * Fungsi-fungsi pembantu tampilan yang dipakai di semua halaman:
 * toast, modal, format angka, loading state, dll.
 */

// ── Toast Notification ────────────────────────────────────────
function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3200);
}

// ── Modal ─────────────────────────────────────────────────────
function openModal(id) {
    document.getElementById(id)?.classList.add('open');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('open');
    // Reset semua form di dalam modal
    modal.querySelectorAll('input, select, textarea').forEach(el => {
        el.value = '';
        el.disabled = false;
    });
    modal.querySelectorAll('[data-hidden-id]').forEach(el => el.value = '');
}

// Tutup modal saat klik overlay
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('open');
    }
});

// ── Format Rupiah ─────────────────────────────────────────────
function formatRp(angka) {
    return 'Rp ' + parseFloat(angka || 0).toLocaleString('id-ID');
}

// ── Format Tanggal ────────────────────────────────────────────
function formatDateTime(isoString) {
    return new Date(isoString).toLocaleString('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
}

// ── Status Stok ───────────────────────────────────────────────
function getStatusStok(stok, minStok) {
    if (stok === 0)          return { label: 'Habis',   cls: 'badge-out' };
    if (stok <= minStok)     return { label: 'Rendah',  cls: 'badge-low' };
    return                          { label: 'Aman',    cls: 'badge-ok'  };
}

// ── Loading State ─────────────────────────────────────────────
function setLoading(elementId, isLoading) {
    const el = document.getElementById(elementId);
    if (!el) return;
    if (isLoading) {
        el.innerHTML = `<div class="loading"><div class="spinner"></div><p>Memuat data...</p></div>`;
    }
}

// ── Navigation ────────────────────────────────────────────────
function navigate(page) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('page-' + page)?.classList.add('active');
    document.querySelector(`.nav-item[data-page="${page}"]`)?.classList.add('active');

    const titles = {
        dashboard: 'Dashboard',      barang: 'Data Barang',
        kategori: 'Kategori',        masuk: 'Barang Masuk',
        keluar: 'Barang Keluar',     riwayat: 'Riwayat Transaksi',
        laporan: 'Laporan',          pengaturan: 'Pengaturan'
    };
    document.getElementById('page-title').textContent = titles[page] || page;

    // Panggil load function masing-masing halaman
    const loaders = {
        dashboard:  loadDashboard,
        barang:     loadBarang,
        kategori:   loadKategori,
        masuk:      () => loadTransaksiForm('masuk'),
        keluar:     () => loadTransaksiForm('keluar'),
        riwayat:    loadRiwayat,
        laporan:    loadLaporan,
    };
    loaders[page]?.();
}

// ── Clock ─────────────────────────────────────────────────────
function updateClock() {
    const el = document.getElementById('sidebar-time');
    if (el) el.textContent = new Date().toLocaleTimeString('id-ID');
}
setInterval(updateClock, 1000);
updateClock();

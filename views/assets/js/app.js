/**
 * BarangKu - Main Application Logic
 * File: views/assets/js/app.js
 *
 * Menghubungkan UI dengan API service.
 * Fungsi ini dipanggil oleh ui.js saat navigasi berpindah halaman.
 *
 * Alur data:
 *   User klik → app.js memanggil api.js → api.js fetch ke PHP backend
 *   → Controller → Model → MySQL → JSON response → app.js render ke DOM
 */

/* ============================================================
   DASHBOARD
============================================================ */
async function loadDashboard() {
    try {
        const [statsRes, trxRes] = await Promise.all([
            BarangAPI.getStats(),
            TransaksiAPI.getAll()
        ]);

        const s = statsRes.data;
        document.getElementById('stat-total-items').textContent = s.total_jenis || 0;
        document.getElementById('stat-total-stock').textContent = parseInt(s.total_stok || 0).toLocaleString('id-ID');
        document.getElementById('stat-low-stock').textContent   = (parseInt(s.stok_habis || 0) + parseInt(s.stok_rendah || 0));
        document.getElementById('stat-trx-today').textContent   = trxRes.data?.filter(t => {
            return new Date(t.created_at).toDateString() === new Date().toDateString();
        }).length || 0;

        // Aktivitas terbaru
        renderActivityList(trxRes.data?.slice(0, 8) || []);

        // Stok kritis
        const barangRes = await BarangAPI.getAll({ status: 'low' });
        renderLowStockList(barangRes.data || []);

    } catch (e) {
        showToast('Gagal memuat dashboard: ' + e.message, 'error');
    }
}

function renderActivityList(trx) {
    const el = document.getElementById('activity-list');
    if (!trx.length) {
        el.innerHTML = '<div class="empty-state"><div class="icon">📭</div><p>Belum ada aktivitas</p></div>';
        return;
    }
    el.innerHTML = trx.map(t => `
        <div class="activity-item">
            <div class="activity-dot ${t.tipe === 'masuk' ? 'success' : 'danger'}"></div>
            <div>
                <div>${t.tipe === 'masuk' ? '⬇️ Masuk' : '⬆️ Keluar'}:
                    <strong>${t.nama_barang}</strong> — ${t.jumlah} ${t.satuan}
                </div>
                <div class="activity-time">${formatDateTime(t.created_at)}</div>
            </div>
        </div>`).join('');
}

function renderLowStockList(barang) {
    const el = document.getElementById('low-stock-list');
    if (!barang.length) {
        el.innerHTML = '<div class="empty-state"><div class="icon">✅</div><p>Semua stok aman</p></div>';
        return;
    }
    el.innerHTML = barang.map(b => `
        <div class="low-stock-item">
            <span>${b.nama}</span>
            <span class="low-stock-qty">${b.stok == 0 ? 'HABIS' : b.stok + ' ' + b.satuan}</span>
        </div>`).join('');
}

/* ============================================================
   BARANG
============================================================ */
let allBarang = [];
let sortKey = 'nama';
let sortDir = 1;

async function loadBarang() {
    setLoading('tbody-barang', true);
    try {
        const [barangRes, katRes] = await Promise.all([
            BarangAPI.getAll(),
            KategoriAPI.getAll()
        ]);
        allBarang = barangRes.data || [];
        populateKategoriFilter(katRes.data || []);
        populateKategoriSelect(katRes.data || []);
        renderBarangTable();
    } catch (e) {
        showToast('Gagal memuat data barang: ' + e.message, 'error');
    }
}

function renderBarangTable() {
    const search  = document.getElementById('search-barang')?.value.toLowerCase() || '';
    const katFil  = document.getElementById('filter-kategori')?.value || '';
    const stokFil = document.getElementById('filter-stok')?.value || '';

    let data = allBarang.filter(b => {
        const matchSearch = b.nama.toLowerCase().includes(search) ||
                            b.sku.toLowerCase().includes(search) ||
                            (b.kategori_nama || '').toLowerCase().includes(search);
        const matchKat  = !katFil  || String(b.kategori_id) === katFil;
        const status    = getStatusStok(b.stok, b.min_stok).label;
        const matchStok = !stokFil || (
            stokFil === 'ok'  && status === 'Aman'   ||
            stokFil === 'low' && status === 'Rendah' ||
            stokFil === 'out' && status === 'Habis'
        );
        return matchSearch && matchKat && matchStok;
    });

    // Sort
    data.sort((a, b) => {
        let va = a[sortKey], vb = b[sortKey];
        if (typeof va === 'string') return va.localeCompare(vb) * sortDir;
        return (va - vb) * sortDir;
    });

    const tbody = document.getElementById('tbody-barang');
    if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="8"><div class="empty-state"><div class="icon">🔍</div><p>Tidak ada barang ditemukan</p></div></td></tr>`;
        return;
    }

    tbody.innerHTML = data.map(b => {
        const { label, cls } = getStatusStok(b.stok, b.min_stok);
        const nilaiStok = (b.stok * b.harga).toLocaleString('id-ID');
        return `<tr>
            <td><span style="font-family:'DM Mono',monospace;font-size:12px;color:var(--muted)">${b.sku}</span></td>
            <td><strong>${b.nama}</strong>${b.deskripsi ? `<br><span style="font-size:11px;color:var(--muted)">${b.deskripsi.substring(0,40)}</span>` : ''}</td>
            <td><span class="category-tag">${b.kategori_emoji || ''} ${b.kategori_nama || '-'}</span></td>
            <td><strong style="font-family:'DM Mono',monospace">${parseInt(b.stok).toLocaleString('id-ID')}</strong> <small style="color:var(--muted)">${b.satuan}</small></td>
            <td>${formatRp(b.harga)}</td>
            <td style="font-family:'DM Mono',monospace;font-size:12px;">Rp ${nilaiStok}</td>
            <td><span class="badge ${cls}">${label}</span></td>
            <td>
                <div class="action-group" style="display:flex;gap:6px;">
                    <button class="btn btn-secondary btn-sm" onclick="lihatDetailBarang(${b.id})">👁</button>
                    <button class="btn btn-secondary btn-sm" onclick="editBarang(${b.id})">✏️</button>
                    <button class="btn btn-danger btn-sm"    onclick="hapusBarang(${b.id}, '${b.nama}')">🗑</button>
                </div>
            </td>
        </tr>`;
    }).join('');
}

function sortTable(key) {
    if (sortKey === key) sortDir *= -1;
    else { sortKey = key; sortDir = 1; }
    renderBarangTable();
}

function populateKategoriFilter(kategori) {
    const sel = document.getElementById('filter-kategori');
    if (!sel) return;
    sel.innerHTML = '<option value="">Semua Kategori</option>' +
        kategori.map(k => `<option value="${k.id}">${k.emoji} ${k.nama}</option>`).join('');
}

function populateKategoriSelect(kategori) {
    const sel = document.getElementById('f-kategori');
    if (!sel) return;
    sel.innerHTML = '<option value="">-- Pilih Kategori --</option>' +
        kategori.map(k => `<option value="${k.id}">${k.emoji} ${k.nama}</option>`).join('');
}

// ── CRUD Barang ───────────────────────────────────────────────
async function simpanBarang() {
    const id         = document.getElementById('f-id').value;
    const sku        = document.getElementById('f-sku').value.trim();
    const nama       = document.getElementById('f-nama').value.trim();
    const kategoriId = document.getElementById('f-kategori').value;

    if (!sku)        return showToast('SKU wajib diisi', 'error');
    if (!nama)       return showToast('Nama barang wajib diisi', 'error');
    if (!kategoriId) return showToast('Pilih kategori', 'error');

    const payload = {
        id: id || undefined,
        sku, nama,
        kategori_id: kategoriId,
        satuan:    document.getElementById('f-satuan').value || 'pcs',
        stok:      document.getElementById('f-stok').value || 0,
        harga:     document.getElementById('f-harga').value || 0,
        lokasi:    document.getElementById('f-lokasi').value,
        min_stok:  document.getElementById('f-min-stok').value || 5,
        deskripsi: document.getElementById('f-deskripsi').value,
    };

    try {
        const res = id ? await BarangAPI.update(payload) : await BarangAPI.create(payload);
        showToast(res.message, 'success');
        closeModal('modal-tambah-barang');
        loadBarang();
    } catch (e) {
        showToast(e.message, 'error');
    }
}

async function lihatDetailBarang(id) {
    try {
        const res = await BarangAPI.getById(id);
        const b   = res.data;
        const { label, cls } = getStatusStok(b.stok, b.min_stok);
        document.getElementById('detail-content').innerHTML = `
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:14px;">
                <div><div class="form-label">SKU</div><div style="font-family:'DM Mono',monospace;margin-top:4px">${b.sku}</div></div>
                <div><div class="form-label">Nama</div><div style="margin-top:4px;font-weight:600">${b.nama}</div></div>
                <div><div class="form-label">Stok</div><div style="margin-top:4px;font-family:'DM Mono',monospace;font-size:20px;font-weight:800">${b.stok}</div></div>
                <div><div class="form-label">Status</div><div style="margin-top:4px"><span class="badge ${cls}">${label}</span></div></div>
                <div><div class="form-label">Harga Satuan</div><div style="margin-top:4px">${formatRp(b.harga)}</div></div>
                <div><div class="form-label">Nilai Stok</div><div style="margin-top:4px;color:var(--accent);font-weight:600">${formatRp(b.stok * b.harga)}</div></div>
                <div><div class="form-label">Lokasi</div><div style="margin-top:4px">${b.lokasi || '-'}</div></div>
                <div><div class="form-label">Min. Stok</div><div style="margin-top:4px">${b.min_stok} ${b.satuan}</div></div>
                <div style="grid-column:1/-1"><div class="form-label">Deskripsi</div><div style="margin-top:4px;color:var(--muted)">${b.deskripsi || '-'}</div></div>
            </div>`;
        openModal('modal-detail-barang');
    } catch (e) {
        showToast('Gagal memuat detail: ' + e.message, 'error');
    }
}

async function editBarang(id) {
    try {
        const [barangRes, katRes] = await Promise.all([
            BarangAPI.getById(id),
            KategoriAPI.getAll()
        ]);
        const b = barangRes.data;
        populateKategoriSelect(katRes.data);
        document.getElementById('modal-barang-title').textContent = '✏️ Edit Barang';
        document.getElementById('f-id').value          = b.id;
        document.getElementById('f-sku').value         = b.sku;
        document.getElementById('f-nama').value        = b.nama;
        document.getElementById('f-kategori').value    = b.kategori_id;
        document.getElementById('f-satuan').value      = b.satuan;
        document.getElementById('f-stok').value        = b.stok;
        document.getElementById('f-stok').disabled     = true; // stok hanya via transaksi
        document.getElementById('f-harga').value       = b.harga;
        document.getElementById('f-lokasi').value      = b.lokasi;
        document.getElementById('f-min-stok').value    = b.min_stok;
        document.getElementById('f-deskripsi').value   = b.deskripsi;
        openModal('modal-tambah-barang');
    } catch (e) {
        showToast('Gagal memuat data: ' + e.message, 'error');
    }
}

async function hapusBarang(id, nama) {
    if (!confirm(`Hapus barang "${nama}"?`)) return;
    try {
        const res = await BarangAPI.delete(id);
        showToast(res.message, 'success');
        loadBarang();
    } catch (e) {
        showToast(e.message, 'error');
    }
}

/* ============================================================
   KATEGORI
============================================================ */
async function loadKategori() {
    setLoading('category-grid', true);
    try {
        const res = await KategoriAPI.getAll();
        const grid = document.getElementById('category-grid');
        const data = res.data || [];
        grid.innerHTML = data.map(k => `
            <div class="category-card" style="background:var(--card);border:1px solid var(--border);border-radius:10px;padding:18px;display:flex;justify-content:space-between;align-items:flex-start;">
                <div>
                    <div style="font-weight:600;font-size:14px;margin-bottom:4px">${k.nama}</div>
                    <div style="font-size:12px;color:var(--muted)">${k.jumlah_barang} jenis • ${parseInt(k.total_stok).toLocaleString('id-ID')} unit</div>
                </div>
                <div style="font-size:28px">${k.emoji}</div>
            </div>`).join('');
    } catch (e) {
        showToast('Gagal memuat kategori: ' + e.message, 'error');
    }
}

async function simpanKategori() {
    const nama  = document.getElementById('f-kat-nama').value.trim();
    const emoji = document.getElementById('f-kat-emoji').value.trim() || '📦';
    if (!nama) return showToast('Nama kategori wajib diisi', 'error');
    try {
        const res = await KategoriAPI.create({ nama, emoji });
        showToast(res.message, 'success');
        closeModal('modal-tambah-kategori');
        loadKategori();
    } catch (e) {
        showToast(e.message, 'error');
    }
}

/* ============================================================
   TRANSAKSI
============================================================ */
async function loadTransaksiForm(tipe) {
    try {
        const res = await BarangAPI.getAll();
        const barang = res.data || [];
        const selectId = tipe === 'masuk' ? 'masuk-barang' : 'keluar-barang';
        const sel = document.getElementById(selectId);
        if (sel) {
            sel.innerHTML = '<option value="">-- Pilih Barang --</option>' +
                barang.map(b => `<option value="${b.id}" data-stok="${b.stok}" data-satuan="${b.satuan}" data-harga="${b.harga}">
                    ${b.sku} — ${b.nama} (Stok: ${b.stok} ${b.satuan})
                </option>`).join('');
        }
        tipe === 'masuk' ? renderMasukHistory() : renderKeluarHistory();
    } catch (e) {
        showToast('Gagal memuat data: ' + e.message, 'error');
    }
}

function updateStokInfo() {
    const sel = document.getElementById('keluar-barang');
    const opt = sel?.options[sel.selectedIndex];
    const el  = document.getElementById('keluar-stok-info');
    if (el && opt?.value) {
        el.value = `${opt.dataset.stok} ${opt.dataset.satuan}`;
    } else if (el) {
        el.value = '-';
    }
}

async function prosesBarangMasuk() {
    const barangId = document.getElementById('masuk-barang').value;
    const jumlah   = parseInt(document.getElementById('masuk-jumlah').value);
    const supplier = document.getElementById('masuk-supplier').value.trim();
    const harga    = parseFloat(document.getElementById('masuk-harga').value) || 0;
    const ket      = document.getElementById('masuk-ket').value.trim();

    if (!barangId) return showToast('Pilih barang', 'error');
    if (!jumlah || jumlah <= 0) return showToast('Jumlah harus > 0', 'error');

    const sel = document.getElementById('masuk-barang');
    const opt = sel.options[sel.selectedIndex];

    try {
        const res = await TransaksiAPI.create({
            barang_id: barangId, tipe: 'masuk',
            jumlah, harga_satuan: harga || opt.dataset.harga,
            pihak: supplier, keterangan: ket
        });
        showToast(res.message, 'success');
        ['masuk-barang','masuk-jumlah','masuk-supplier','masuk-harga','masuk-ket']
            .forEach(id => { const el = document.getElementById(id); if(el) el.value = ''; });
        renderMasukHistory();
    } catch (e) {
        showToast(e.message, 'error');
    }
}

async function prosesBarangKeluar() {
    const barangId = document.getElementById('keluar-barang').value;
    const jumlah   = parseInt(document.getElementById('keluar-jumlah').value);
    const tujuan   = document.getElementById('keluar-tujuan').value.trim();
    const ket      = document.getElementById('keluar-ket').value.trim();
    const sel      = document.getElementById('keluar-barang');
    const opt      = sel.options[sel.selectedIndex];

    if (!barangId) return showToast('Pilih barang', 'error');
    if (!jumlah || jumlah <= 0) return showToast('Jumlah harus > 0', 'error');
    if (jumlah > parseInt(opt.dataset.stok)) return showToast('Stok tidak mencukupi!', 'error');

    try {
        const res = await TransaksiAPI.create({
            barang_id: barangId, tipe: 'keluar',
            jumlah, harga_satuan: opt.dataset.harga,
            pihak: tujuan, keterangan: ket
        });
        showToast(res.message, 'success');
        ['keluar-barang','keluar-jumlah','keluar-tujuan','keluar-ket','keluar-stok-info']
            .forEach(id => { const el = document.getElementById(id); if(el) el.value = ''; });
        renderKeluarHistory();
    } catch (e) {
        showToast(e.message, 'error');
    }
}

async function renderMasukHistory() {
    try {
        const res  = await TransaksiAPI.getAll({ tipe: 'masuk' });
        const tbody = document.getElementById('tbody-masuk');
        const data  = res.data || [];
        tbody.innerHTML = data.length === 0
            ? `<tr><td colspan="7"><div class="empty-state"><div class="icon">📭</div><p>Belum ada transaksi masuk</p></div></td></tr>`
            : data.map(t => `<tr>
                <td style="font-size:12px;font-family:'DM Mono',monospace">${formatDateTime(t.created_at)}</td>
                <td><span style="font-family:'DM Mono',monospace;font-size:12px">${t.sku}</span></td>
                <td>${t.nama_barang}</td>
                <td style="color:var(--green);font-family:'DM Mono',monospace">+${t.jumlah}</td>
                <td>${t.pihak || '-'}</td>
                <td>${formatRp(t.jumlah * t.harga_satuan)}</td>
                <td style="color:var(--muted);font-size:12px">${t.keterangan || '-'}</td>
              </tr>`).join('');
    } catch(e) { /* silent */ }
}

async function renderKeluarHistory() {
    try {
        const res  = await TransaksiAPI.getAll({ tipe: 'keluar' });
        const tbody = document.getElementById('tbody-keluar');
        const data  = res.data || [];
        tbody.innerHTML = data.length === 0
            ? `<tr><td colspan="7"><div class="empty-state"><div class="icon">📭</div><p>Belum ada transaksi keluar</p></div></td></tr>`
            : data.map(t => `<tr>
                <td style="font-size:12px;font-family:'DM Mono',monospace">${formatDateTime(t.created_at)}</td>
                <td><span style="font-family:'DM Mono',monospace;font-size:12px">${t.sku}</span></td>
                <td>${t.nama_barang}</td>
                <td style="color:var(--red);font-family:'DM Mono',monospace">-${t.jumlah}</td>
                <td>${t.pihak || '-'}</td>
                <td>${formatRp(t.jumlah * t.harga_satuan)}</td>
                <td style="color:var(--muted);font-size:12px">${t.keterangan || '-'}</td>
              </tr>`).join('');
    } catch(e) { /* silent */ }
}

async function loadRiwayat() {
    const tipe = document.getElementById('filter-tipe')?.value || '';
    const kw   = document.getElementById('search-riwayat')?.value || '';
    try {
        const res  = await TransaksiAPI.getAll({ tipe, q: kw });
        const tbody = document.getElementById('tbody-riwayat');
        const data  = res.data || [];
        tbody.innerHTML = data.length === 0
            ? `<tr><td colspan="8"><div class="empty-state"><div class="icon">📭</div><p>Tidak ada transaksi</p></div></td></tr>`
            : data.map(t => {
                const isMasuk = t.tipe === 'masuk';
                return `<tr>
                    <td style="font-size:12px;font-family:'DM Mono',monospace">${formatDateTime(t.created_at)}</td>
                    <td><span class="badge ${isMasuk ? 'badge-ok' : 'badge-out'}">${isMasuk ? '⬇ MASUK' : '⬆ KELUAR'}</span></td>
                    <td><span style="font-family:'DM Mono',monospace;font-size:12px">${t.sku}</span></td>
                    <td>${t.nama_barang}</td>
                    <td style="color:${isMasuk ? 'var(--green)' : 'var(--red)'};font-family:'DM Mono',monospace">${isMasuk ? '+' : '-'}${t.jumlah}</td>
                    <td>${t.pihak || '-'}</td>
                    <td>${formatRp(t.jumlah * t.harga_satuan)}</td>
                    <td style="color:var(--muted);font-size:12px">${t.keterangan || '-'}</td>
                </tr>`;
            }).join('');
    } catch(e) {
        showToast('Gagal memuat riwayat: ' + e.message, 'error');
    }
}

async function loadLaporan() {
    try {
        const [summaryRes, barangRes, katRes] = await Promise.all([
            TransaksiAPI.getSummary(),
            BarangAPI.getAll(),
            KategoriAPI.getAll()
        ]);
        const s = summaryRes.data;
        const barang   = barangRes.data || [];
        const kategori = katRes.data || [];

        document.getElementById('rep-nilai').textContent  = formatRp(barang.reduce((a, b) => a + b.stok * b.harga, 0));
        document.getElementById('rep-masuk').textContent  = parseInt(s.total_masuk  || 0).toLocaleString('id-ID');
        document.getElementById('rep-keluar').textContent = parseInt(s.total_keluar || 0).toLocaleString('id-ID');

        // Chart kategori
        const katData = kategori.map(k => ({
            nama: k.emoji + ' ' + k.nama,
            val:  barang.filter(b => String(b.kategori_id) === String(k.id)).reduce((a, b) => a + parseInt(b.stok), 0)
        })).filter(x => x.val > 0).sort((a, b) => b.val - a.val);
        const maxKat = Math.max(...katData.map(x => x.val), 1);
        document.getElementById('chart-kategori').innerHTML = katData.map(x => `
            <div class="chart-bar-row" style="display:flex;align-items:center;gap:10px;margin-bottom:8px;font-size:12px;">
                <div style="width:110px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${x.nama}</div>
                <div style="flex:1;background:var(--bg3);border-radius:3px;height:8px;overflow:hidden">
                    <div style="height:100%;border-radius:3px;background:var(--accent);width:${(x.val/maxKat*100).toFixed(1)}%;transition:width 0.5s"></div>
                </div>
                <div style="width:32px;text-align:right;font-family:'DM Mono',monospace">${x.val}</div>
            </div>`).join('') || '<div class="empty-state"><p>Belum ada data</p></div>';

        // Chart top barang
        const topData = [...barang].sort((a, b) => b.stok - a.stok).slice(0, 5);
        const maxTop  = Math.max(...topData.map(x => x.stok), 1);
        document.getElementById('chart-top-barang').innerHTML = topData.map(x => `
            <div class="chart-bar-row" style="display:flex;align-items:center;gap:10px;margin-bottom:8px;font-size:12px;">
                <div style="width:110px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="${x.nama}">${x.nama}</div>
                <div style="flex:1;background:var(--bg3);border-radius:3px;height:8px;overflow:hidden">
                    <div style="height:100%;border-radius:3px;background:var(--green);width:${(x.stok/maxTop*100).toFixed(1)}%;transition:width 0.5s"></div>
                </div>
                <div style="width:32px;text-align:right;font-family:'DM Mono',monospace">${x.stok}</div>
            </div>`).join('') || '<div class="empty-state"><p>Belum ada data</p></div>';
    } catch(e) {
        showToast('Gagal memuat laporan: ' + e.message, 'error');
    }
}

// ── Init ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    navigate('dashboard');
});

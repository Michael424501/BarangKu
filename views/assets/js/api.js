/**
 * BarangKu - API Service
 * File: views/assets/js/api.js
 *
 * Semua komunikasi dengan backend PHP ada di sini.
 * Menggunakan Fetch API untuk request HTTP ke endpoint PHP.
 *
 * Komponen lain (barang.js, transaksi.js, dll) memanggil
 * fungsi dari file ini — mereka tidak boleh langsung fetch sendiri.
 */

const BASE_URL = '/barangku';

/**
 * Helper: fetch wrapper dengan JSON body & error handling
 */
async function apiRequest(endpoint, method = 'GET', body = null) {
    const options = {
        method,
        headers: { 'Content-Type': 'application/json' },
    };
    if (body) options.body = JSON.stringify(body);

    try {
        const res  = await fetch(BASE_URL + endpoint, options);
        const data = await res.json();

        if (!res.ok) {
            throw new Error(data.message || `HTTP error ${res.status}`);
        }
        return data;

    } catch (err) {
        console.error(`[API] ${method} ${endpoint}:`, err.message);
        throw err;
    }
}

// ── Barang ───────────────────────────────────────────────────────
const BarangAPI = {
    getAll(params = {})  {
        const qs = new URLSearchParams(params).toString();
        return apiRequest(`/barang${qs ? '?' + qs : ''}`);
    },
    getById(id)          { return apiRequest(`/barang/detail?id=${id}`); },
    getStats()           { return apiRequest('/barang/stats'); },
    create(data)         { return apiRequest('/barang', 'POST', data); },
    update(data)         { return apiRequest('/barang/update', 'POST', data); },
    delete(id)           { return apiRequest(`/barang?id=${id}`, 'DELETE'); },
};

// ── Kategori ─────────────────────────────────────────────────────
const KategoriAPI = {
    getAll()     { return apiRequest('/kategori'); },
    create(data) { return apiRequest('/kategori', 'POST', data); },
    update(data) { return apiRequest('/kategori/update', 'POST', data); },
    delete(id)   { return apiRequest(`/kategori?id=${id}`, 'DELETE'); },
};

// ── Transaksi ────────────────────────────────────────────────────
const TransaksiAPI = {
    getAll(params = {}) {
        const qs = new URLSearchParams(params).toString();
        return apiRequest(`/transaksi${qs ? '?' + qs : ''}`);
    },
    create(data)   { return apiRequest('/transaksi', 'POST', data); },
    getSummary()   { return apiRequest('/transaksi/summary'); },
};

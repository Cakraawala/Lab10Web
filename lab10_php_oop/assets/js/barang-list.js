// assets/js/barang-list.js - Praktikum 13
// Pencarian (dengan debounce) dan pagination barang melalui api/barang-list.php

const keywordInput = document.getElementById('keyword');
const perPageSelect = document.getElementById('per-page');
const urutSelect = document.getElementById('urut');
const listContainer = document.getElementById('daftar-cari');
const paginationContainer = document.getElementById('pagination');
const statusElement = document.getElementById('status');
const API = listContainer.dataset.api;

let currentPage = 1;
let debounceTimer = null;
let requestAktif = null; // request lama dibatalkan jika ada request baru

function rupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

async function loadBarang(page = 1) {
    currentPage = page;
    statusElement.textContent = 'Memuat data...';

    const params = new URLSearchParams({
        q: keywordInput.value.trim(),
        page: String(currentPage),
        per_page: perPageSelect.value,
        urut: urutSelect.value
    });

    if (requestAktif) requestAktif.abort();
    requestAktif = new AbortController();

    try {
        const response = await fetch(`${API}?${params}`, { signal: requestAktif.signal });
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Permintaan gagal');
        }

        currentPage = result.pagination.current_page;
        renderBarang(result.data);
        renderPagination(result.pagination);
        statusElement.textContent = `${result.pagination.total} data ditemukan.`;
    } catch (error) {
        if (error.name === 'AbortError') return; // dibatalkan oleh request yang lebih baru
        listContainer.textContent = 'Data gagal dimuat.';
        paginationContainer.replaceChildren();
        statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
        console.error(error);
    }
}

function renderBarang(items) {
    listContainer.replaceChildren();

    if (items.length === 0) {
        listContainer.textContent = 'Data tidak ditemukan.';
        return;
    }

    const tabel = document.createElement('table');
    tabel.className = 'data';
    const kepala = document.createElement('tr');
    ['ID', 'Nama Barang', 'Kategori', 'Harga Jual', 'Stok'].forEach((teks) => {
        const th = document.createElement('th');
        th.textContent = teks;
        kepala.appendChild(th);
    });
    tabel.appendChild(kepala);

    items.forEach((item) => {
        const tr = document.createElement('tr');
        [[item.id, 'angka'], [item.nama], [item.kategori], [rupiah(item.harga_jual), 'angka'], [item.stok, 'angka']]
            .forEach(([nilai, kelas]) => {
                const td = document.createElement('td');
                // textContent mencegah data dari server diperlakukan sebagai HTML
                td.textContent = nilai;
                if (kelas) td.className = kelas;
                tr.appendChild(td);
            });
        tabel.appendChild(tr);
    });

    listContainer.appendChild(tabel);
}

function tombol(teks, halaman, nonaktif, aktif) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = teks;
    btn.disabled = nonaktif;
    if (aktif) {
        btn.className = 'aktif';
        btn.setAttribute('aria-current', 'page');
    }
    btn.addEventListener('click', () => loadBarang(halaman));
    return btn;
}

function renderPagination(info) {
    paginationContainer.replaceChildren();
    if (info.total_pages <= 1) return;

    paginationContainer.append(tombol('Sebelumnya', info.current_page - 1, info.current_page <= 1));
    for (let i = 1; i <= info.total_pages; i++) {
        paginationContainer.append(tombol(String(i), i, false, i === info.current_page));
    }
    paginationContainer.append(tombol('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages));

    const label = document.createElement('span');
    label.textContent = `Halaman ${info.current_page} dari ${info.total_pages}`;
    paginationContainer.append(label);
}

keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        loadBarang(1); // kata kunci baru selalu dimulai dari halaman pertama
    }, 350);
});
perPageSelect.addEventListener('change', () => loadBarang(1));
urutSelect.addEventListener('change', () => loadBarang(1));

// muat data awal
loadBarang(1);

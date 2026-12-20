// assets/js/barang-api.js - Praktikum 12
// Mengambil (GET), menambah (POST), dan menghapus (DELETE) barang melalui api/barang.php

const container = document.getElementById('daftar-barang');
// alamat API dan token CSRF dikirim dari PHP lewat atribut data-*
const API = container.dataset.api;
const CSRF = container.dataset.csrf;
const SUDAH_LOGIN = container.dataset.login === '1';

const filter = document.getElementById('filter-kategori');
const form = document.getElementById('form-barang');
const pesan = document.getElementById('pesan-api');

function rupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

function tampilPesan(jenis, teks) {
    pesan.className = 'pesan ' + jenis;
    pesan.textContent = teks;
}

function sel(teks, kelas) {
    const td = document.createElement('td');
    td.textContent = teks; // textContent: karakter HTML tampil sebagai teks biasa
    if (kelas) td.className = kelas;
    return td;
}

async function loadBarang() {
    container.textContent = 'Memuat data...';

    let url = API;
    if (filter.value !== '') {
        url += '?kategori=' + encodeURIComponent(filter.value);
    }

    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        if (result.data.length === 0) {
            container.textContent = 'Belum ada data barang.';
            return;
        }

        const tabel = document.createElement('table');
        tabel.className = 'data';
        const kepala = ['ID', 'Nama Barang', 'Kategori', 'Harga Beli', 'Harga Jual', 'Stok'];
        if (SUDAH_LOGIN) kepala.push('Aksi');
        const trKepala = document.createElement('tr');
        kepala.forEach((judul) => {
            const th = document.createElement('th');
            th.textContent = judul;
            trKepala.appendChild(th);
        });
        tabel.appendChild(trKepala);

        result.data.forEach((barang) => {
            const tr = document.createElement('tr');
            tr.append(
                sel(barang.id, 'angka'),
                sel(barang.nama),
                sel(barang.kategori),
                sel(rupiah(barang.harga_beli), 'angka'),
                sel(rupiah(barang.harga_jual), 'angka'),
                sel(barang.stok, 'angka')
            );
            if (SUDAH_LOGIN) {
                const td = document.createElement('td');
                const tombol = document.createElement('button');
                tombol.type = 'button';
                tombol.className = 'link-hapus';
                tombol.textContent = 'Hapus';
                tombol.addEventListener('click', () => hapusBarang(barang));
                td.appendChild(tombol);
                tr.appendChild(td);
            }
            tabel.appendChild(tr);
        });

        container.replaceChildren(tabel);
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

async function hapusBarang(barang) {
    if (!confirm('Yakin ingin menghapus "' + barang.nama + '"?')) return;

    try {
        const response = await fetch(API + '?id=' + barang.id, {
            method: 'DELETE',
            headers: { 'X-CSRF-Token': CSRF }
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }
        tampilPesan('sukses', result.message);
        await loadBarang();
    } catch (error) {
        tampilPesan('gagal', 'Gagal: ' + error.message);
    }
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        nama: document.getElementById('nama').value.trim(),
        kategori: document.getElementById('kategori').value,
        harga_beli: document.getElementById('harga_beli').value,
        harga_jual: document.getElementById('harga_jual').value,
        stok: document.getElementById('stok').value
    };

    tampilPesan('', 'Mengirim data...');

    try {
        const response = await fetch(API, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': CSRF
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        tampilPesan('sukses', result.message + ' (ID ' + result.id + ').');
        form.reset();
        await loadBarang();
    } catch (error) {
        tampilPesan('gagal', 'Gagal: ' + error.message);
    }
});

filter.addEventListener('change', loadBarang);
document.getElementById('muat-ulang').addEventListener('click', loadBarang);
document.addEventListener('DOMContentLoaded', loadBarang);

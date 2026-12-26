<?php
// menu disesuaikan dengan status login
// (menyembunyikan menu bukan pengganti pemeriksaan akses di router)
function menu($route, $teks, $routeKey)
{
    $aktif = $route === $routeKey ? "aktif" : "";
    return '<a class="' . $aktif . '" href="' . url($route) . '">' . e($teks) . '</a>';
}
?>
<nav>
<?php if (Auth::check()): ?>
    <span class="judul-menu">Akun</span>
    <?= menu("dashboard/index", "Dashboard", $routeKey) ?>
    <?= menu("profil/index", "Profil", $routeKey) ?>
    <?php if (Auth::user()["role"] === "admin"): ?>
        <?= menu("admin/kelola", "Kelola Pengguna", $routeKey) ?>
    <?php endif; ?>

    <span class="judul-menu">Barang</span>
    <?= menu("barang/index", "Daftar Barang", $routeKey) ?>
    <?= menu("barang/tambah", "Tambah Barang", $routeKey) ?>
    <?= menu("barang/api-demo", "Barang (API)", $routeKey) ?>
    <?= menu("barang/cari", "Cari Barang", $routeKey) ?>

    <span class="judul-menu">Kategori</span>
    <?= menu("kategori/index", "Daftar Kategori", $routeKey) ?>
    <?= menu("kategori/tambah", "Tambah Kategori", $routeKey) ?>

    <a class="keluar" href="<?= url("auth/logout") ?>">Logout</a>
<?php else: ?>
    <span class="judul-menu">Akun</span>
    <?= menu("auth/login", "Login", $routeKey) ?>
    <?= menu("auth/register", "Registrasi", $routeKey) ?>

    <span class="judul-menu">Data</span>
    <?= menu("barang/index", "Daftar Barang", $routeKey) ?>
    <?= menu("barang/api-demo", "Barang (API)", $routeKey) ?>
    <?= menu("barang/cari", "Cari Barang", $routeKey) ?>
    <?= menu("kategori/index", "Daftar Kategori", $routeKey) ?>
<?php endif; ?>
</nav>

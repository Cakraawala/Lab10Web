<nav>
    <span class="judul-menu">Barang</span>
    <a class="<?= $routeKey === "barang/index" ? "aktif" : "" ?>" href="<?= url("barang/index") ?>">Daftar Barang</a>
    <a class="<?= $routeKey === "barang/tambah" ? "aktif" : "" ?>" href="<?= url("barang/tambah") ?>">Tambah Barang</a>

    <span class="judul-menu">Kategori</span>
    <a class="<?= $routeKey === "kategori/index" ? "aktif" : "" ?>" href="<?= url("kategori/index") ?>">Daftar Kategori</a>
    <a class="<?= $routeKey === "kategori/tambah" ? "aktif" : "" ?>" href="<?= url("kategori/tambah") ?>">Tambah Kategori</a>
</nav>

<?php
$pageTitle = 'Data Barang (Integrasi CRUD OOP)';
$filterKat = trim((string)($_GET['kategori'] ?? ''));
$keyword = trim((string)($_GET['q'] ?? ''));
$kategoriList = ['Elektronik', 'Komputer', 'Aksesoris'];
$daftarBarang = ($db instanceof Database) ? $db->getAllBarang($filterKat, $keyword) : [];
$isFiltered = $filterKat !== '' || $keyword !== '';
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Data Barang (Integrasi CRUD)</h1>
        <p class="page-lead">Migrasi modul CRUD inventaris dari Praktikum 9 ke arsitektur OOP menggunakan class <code>Form</code> dan <code>Database</code> (MySQLi).</p>
    </div>
    <div class="page-head-actions">
        <?php if (Auth::check()): ?>
            <a href="<?= e(url('barang/tambah')); ?>" class="btn btn-primary">Tambah Barang</a>
        <?php else: ?>
            <a href="<?= e(url('auth/login')); ?>" class="btn btn-secondary">Login untuk Kelola</a>
        <?php endif; ?>
    </div>
</div>

<section class="panel">
    <form method="get" action="<?= e(url('barang/index')); ?>" class="toolbar-form" data-loading-form>
        <div class="toolbar-field">
            <label class="form-label" for="barang_kat">Kategori</label>
            <select class="form-control" id="barang_kat" name="kategori">
                <option value="">Semua kategori</option>
                <?php foreach ($kategoriList as $kat): ?>
                    <option value="<?= e($kat); ?>" <?= $filterKat === $kat ? 'selected' : ''; ?>><?= e($kat); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="toolbar-field">
            <label class="form-label" for="barang_q">Cari Nama Barang</label>
            <input class="form-control" type="text" id="barang_q" name="q" value="<?= e($keyword); ?>" placeholder="Nama barang atau spesifikasi">
        </div>
        <div class="toolbar-actions">
            <button type="submit" class="btn btn-secondary">Terapkan Filter</button>
            <?php if ($isFiltered): ?>
                <a href="<?= e(url('barang/index')); ?>" class="btn btn-secondary">Atur Ulang</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if (empty($daftarBarang)): ?>
        <div class="empty-state">
            <?php if ($isFiltered): ?>
                <h3>Tidak ada barang yang sesuai pencarian</h3>
                <p>Ubah kategori atau kata kunci pencarian untuk melihat daftar inventaris lainnya.</p>
                <a href="<?= e(url('barang/index')); ?>" class="btn btn-secondary">Tampilkan Semua Barang</a>
            <?php else: ?>
                <h3>Daftar barang masih kosong</h3>
                <p>Belum ada data barang tersimpan pada tabel <code>data_barang</code>.</p>
                <a href="<?= e(url('barang/tambah')); ?>" class="btn btn-primary">Tambah Barang Pertama</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarBarang as $brg): ?>
                        <tr>
                            <td>
                                <div class="row-title"><?= e($brg['nama']); ?></div>
                                <?php if (!empty($brg['deskripsi'])): ?>
                                    <div class="row-excerpt"><?= e($brg['deskripsi']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($brg['kategori']); ?></td>
                            <td><?= e(formatRupiah($brg['harga_beli'])); ?></td>
                            <td><strong><?= e(formatRupiah($brg['harga_jual'])); ?></strong></td>
                            <td><?= (int)$brg['stok']; ?> unit</td>
                            <td>
                                <?php if (Auth::check()): ?>
                                    <div class="action-cell">
                                        <a href="<?= e(url('barang/ubah/' . (int)$brg['id_barang'])); ?>" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form
                                            method="post"
                                            action="<?= e(url('barang/hapus')); ?>"
                                            class="inline-form"
                                            data-confirm="Hapus barang '<?= e($brg['nama']); ?>' dari inventaris?"
                                        >
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
                                            <input type="hidden" name="id_barang" value="<?= (int)$brg['id_barang']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="field-help">Login diperlukan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php
$pageTitle = 'Daftar Artikel';
$filterKategori = isset($_GET['kategori']) && $_GET['kategori'] !== '' ? (int)$_GET['kategori'] : null;
$keyword = trim((string)($_GET['q'] ?? ''));

$daftarKategori = [];
$daftarArtikel = [];
$queryError = '';

if ($db instanceof Database) {
    try {
        $daftarKategori = $db->getAllKategori();
        $daftarArtikel = $db->getAllArtikel($filterKategori, $keyword);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $queryError = 'Gagal memuat data artikel dari database.';
    }
}
$isFiltered = ($filterKategori !== null && $filterKategori > 0) || $keyword !== '';
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Daftar Artikel</h1>
        <p class="page-lead">Kelola artikel melalui class <code>Database</code> (MySQLi prepared statement) dan class <code>Form</code> pada kerangka modular.</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= e(url('artikel/api-demo')); ?>" class="btn btn-secondary">Demo Fetch API</a>
        <?php if (Auth::check()): ?>
            <a href="<?= e(url('artikel/tambah')); ?>" class="btn btn-primary">Tambah Artikel</a>
        <?php else: ?>
            <a href="<?= e(url('auth/login')); ?>" class="btn btn-secondary">Login untuk Kelola</a>
        <?php endif; ?>
    </div>
</div>

<section class="ledger-strip" aria-label="Ringkasan Data Database">
    <a href="<?= e(url('artikel/index')); ?>" class="ledger-item">
        <span class="ledger-label">Total Artikel</span>
        <span class="ledger-value"><?= (int)$dbCounts['artikel']; ?></span>
    </a>
    <a href="<?= e(url('kategori/index')); ?>" class="ledger-item">
        <span class="ledger-label">Kategori</span>
        <span class="ledger-value"><?= (int)$dbCounts['kategori']; ?></span>
    </a>
    <a href="<?= e(url('barang/index')); ?>" class="ledger-item">
        <span class="ledger-label">Data Barang</span>
        <span class="ledger-value"><?= (int)$dbCounts['barang']; ?></span>
    </a>
    <a href="<?= e(url('user/index')); ?>" class="ledger-item">
        <span class="ledger-label">Pengguna</span>
        <span class="ledger-value"><?= (int)$dbCounts['users']; ?></span>
    </a>
</section>

<section class="panel">
    <form method="get" action="<?= e(url('artikel/index')); ?>" class="toolbar-form" data-loading-form>
        <div class="toolbar-field">
            <label class="form-label" for="filter_kategori">Filter Kategori</label>
            <select class="form-control" id="filter_kategori" name="kategori">
                <option value="">Semua kategori</option>
                <?php foreach ($daftarKategori as $kat): ?>
                    <option value="<?= (int)$kat['id']; ?>" <?= $filterKategori === (int)$kat['id'] ? 'selected' : ''; ?>>
                        <?= e($kat['nama_kategori']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="toolbar-field">
            <label class="form-label" for="filter_q">Cari Judul atau Tag</label>
            <input class="form-control" type="text" id="filter_q" name="q" value="<?= e($keyword); ?>" placeholder="Kata kunci judul, tag, atau isi">
        </div>
        <div class="toolbar-actions">
            <button type="submit" class="btn btn-secondary">Terapkan Filter</button>
            <?php if ($isFiltered): ?>
                <a href="<?= e(url('artikel/index')); ?>" class="btn btn-secondary">Atur Ulang</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($queryError !== ''): ?>
        <div class="alert alert-error" role="alert"><?= e($queryError); ?></div>
    <?php elseif (empty($daftarArtikel)): ?>
        <div class="empty-state">
            <?php if ($isFiltered): ?>
                <h3>Tidak ada artikel yang cocok dengan filter</h3>
                <p>Pencarian dengan kata kunci atau kategori terpilih tidak menemukan baris data. Hapus filter untuk melihat seluruh artikel.</p>
                <a href="<?= e(url('artikel/index')); ?>" class="btn btn-secondary">Tampilkan Semua Artikel</a>
            <?php else: ?>
                <h3>Belum ada artikel tersimpan</h3>
                <p>Tabel <code>artikel</code> masih kosong. Tambahkan artikel pertama untuk mulai mengelola konten.</p>
                <a href="<?= e(url('artikel/tambah')); ?>" class="btn btn-primary">Tambah Artikel Pertama</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul &amp; Ringkasan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tag</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarArtikel as $art): ?>
                        <?php
                        $isiRingkas = mb_strlen($art['isi']) > 110
                            ? mb_substr($art['isi'], 0, 110) . '...'
                            : $art['isi'];
                        $statusClass = $art['status'] === 'Terbit' ? 'status-terbit' : 'status-draf';
                        ?>
                        <tr>
                            <td>
                                <div class="row-title"><?= e($art['judul']); ?></div>
                                <div class="row-excerpt"><?= e($isiRingkas); ?></div>
                            </td>
                            <td><?= e($art['nama_kategori']); ?></td>
                            <td>
                                <span class="status-tag <?= $statusClass; ?>"><?= e($art['status']); ?></span>
                            </td>
                            <td><?= $art['tag'] !== '' ? e($art['tag']) : '<span class="field-help">Tanpa tag</span>'; ?></td>
                            <td>
                                <?php if (Auth::check()): ?>
                                    <div class="action-cell">
                                        <a href="<?= e(url('artikel/ubah/' . (int)$art['id'])); ?>" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form
                                            method="post"
                                            action="<?= e(url('artikel/hapus')); ?>"
                                            class="inline-form"
                                            data-confirm="Hapus artikel '<?= e($art['judul']); ?>' dari database?"
                                        >
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
                                            <input type="hidden" name="id" value="<?= (int)$art['id']; ?>">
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

<?php
$pageTitle = 'Daftar Kategori';
$daftarKategori = ($db instanceof Database) ? $db->getAllKategori() : [];
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Daftar Kategori</h1>
        <p class="page-lead">Modul kategori hasil latihan pengayaan routing, template sidebar, dan relasi tabel <code>artikel</code>.</p>
    </div>
    <div class="page-head-actions">
        <?php if (Auth::check()): ?>
            <a href="<?= e(url('kategori/tambah')); ?>" class="btn btn-primary">Tambah Kategori</a>
        <?php else: ?>
            <a href="<?= e(url('auth/login')); ?>" class="btn btn-secondary">Login untuk Kelola</a>
        <?php endif; ?>
    </div>
</div>

<section class="panel">
    <?php if (empty($daftarKategori)): ?>
        <div class="empty-state">
            <h3>Belum ada kategori tersimpan</h3>
            <p>Tambahkan kategori terlebih dahulu agar artikel dapat dikelompokkan dengan rapi.</p>
            <a href="<?= e(url('kategori/tambah')); ?>" class="btn btn-primary">Tambah Kategori Pertama</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Artikel</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarKategori as $kat): ?>
                        <tr>
                            <td><strong><?= e($kat['nama_kategori']); ?></strong></td>
                            <td><code><?= e($kat['slug']); ?></code></td>
                            <td><?= $kat['deskripsi'] !== '' ? e($kat['deskripsi']) : '<span class="field-help">Tanpa deskripsi</span>'; ?></td>
                            <td><?= (int)$kat['total_artikel']; ?> artikel</td>
                            <td>
                                <?php if (Auth::check()): ?>
                                    <div class="action-cell">
                                        <a href="<?= e(url('kategori/ubah/' . (int)$kat['id'])); ?>" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form
                                            method="post"
                                            action="<?= e(url('kategori/hapus')); ?>"
                                            class="inline-form"
                                            data-confirm="Hapus kategori '<?= e($kat['nama_kategori']); ?>'?"
                                        >
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
                                            <input type="hidden" name="id" value="<?= (int)$kat['id']; ?>">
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

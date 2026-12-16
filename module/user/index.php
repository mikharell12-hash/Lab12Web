<?php
$pageTitle = 'Data Pengguna';
$daftarUser = ($db instanceof Database) ? $db->getAllUsers() : [];
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Data Pengguna</h1>
        <p class="page-lead">Pengelolaan tabel <code>users</code> pada database <code>latihan_oop</code> melalui class <code>Database</code> dan <code>Form</code>.</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= e(url('user/tambah')); ?>" class="btn btn-primary">Tambah Pengguna</a>
    </div>
</div>

<section class="panel">
    <?php if (empty($daftarUser)): ?>
        <div class="empty-state">
            <h3>Belum ada pengguna terdaftar</h3>
            <p>Tambahkan pengguna baru untuk menguji method <code>insertUser()</code> dan <code>getAllUsers()</code>.</p>
            <a href="<?= e(url('user/tambah')); ?>" class="btn btn-primary">Tambah Pengguna Pertama</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarUser as $usr): ?>
                        <tr>
                            <td><?= (int)$usr['id']; ?></td>
                            <td><strong><?= e($usr['nama']); ?></strong></td>
                            <td><?= e($usr['email']); ?></td>
                            <td><?= e($usr['role']); ?></td>
                            <td>
                                <div class="action-cell">
                                    <a href="<?= e(url('user/ubah/' . (int)$usr['id'])); ?>" class="btn btn-secondary btn-sm">Ubah</a>
                                    <form
                                        method="post"
                                        action="<?= e(url('user/hapus')); ?>"
                                        class="inline-form"
                                        data-confirm="Hapus pengguna '<?= e($usr['nama']); ?>' dari database?"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?= (int)$usr['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

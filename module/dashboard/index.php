<?php
Auth::requireLogin();

$pageTitle = 'Dashboard Pengguna';
$user = Auth::user();
$isAdmin = Auth::isRole('admin');
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Dashboard</h1>
        <p class="page-lead">Selamat datang, <strong><?= e($user['nama']); ?></strong>. Halaman ini terproteksi di sisi server melalui <code>Auth::requireLogin()</code>.</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= e(url('artikel/tambah')); ?>" class="btn btn-primary">Tambah Artikel</a>
        <form method="post" action="<?= e(url('auth/logout')); ?>" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
            <button type="submit" class="btn btn-secondary">Logout</button>
        </form>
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

<div class="split-layout">
    <section class="panel">
        <h2>Informasi Sesi Aktif</h2>
        <dl class="result-list">
            <dt>ID Pengguna</dt>
            <dd>#<?= (int)$user['id']; ?></dd>
            <dt>Nama</dt>
            <dd><?= e($user['nama']); ?></dd>
            <dt>Email</dt>
            <dd><?= e($user['email']); ?></dd>
            <dt>Role</dt>
            <dd>
                <span class="role-badge role-<?= $isAdmin ? 'admin' : 'user'; ?>"><?= e($user['role']); ?></span>
            </dd>
            <dt>Status Sesi</dt>
            <dd>Aktif (ID sesi diregenerasi saat login)</dd>
        </dl>
    </section>

    <section class="panel">
        <h2>Akses Cepat Modul</h2>
        <p class="page-lead">Gunakan tautan di bawah untuk membuka profil sesi, mengelola data CRUD, atau menguji hak akses role.</p>
        <div class="form-actions">
            <a href="<?= e(url('profil/index')); ?>" class="btn btn-secondary">Lihat Profil Saya</a>
            <a href="<?= e(url('artikel/api-demo')); ?>" class="btn btn-secondary">Demo Fetch API</a>
            <a href="<?= e(url('artikel/index')); ?>" class="btn btn-secondary">Kelola Artikel</a>
            <a href="<?= e(url('barang/index')); ?>" class="btn btn-secondary">Kelola Barang</a>
            <?php if ($isAdmin): ?>
                <a href="<?= e(url('admin/kelola')); ?>" class="btn btn-primary">Panel Kelola Admin</a>
            <?php else: ?>
                <a href="<?= e(url('admin/kelola')); ?>" class="btn btn-secondary">Uji Akses Admin (403)</a>
            <?php endif; ?>
        </div>
    </section>
</div>

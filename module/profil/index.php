<?php
Auth::requireLogin();

$pageTitle = 'Profil Pengguna';
$sessionUser = Auth::user();
$dbUser = ($db instanceof Database) ? $db->getUserById((int)$sessionUser['id']) : null;
$sessionKeys = array_keys($sessionUser);
$containsHash = array_key_exists('password_hash', $sessionUser) || array_key_exists('password', $sessionUser);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Profil Saya</h1>
        <p class="page-lead">Data akun dibaca dari sesi PHP (<code>$_SESSION['user']</code>) tanpa menyimpan password ataupun <code>password_hash</code> di dalam sesi.</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= e(url('dashboard/index')); ?>" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>
</div>

<div class="split-layout">
    <section class="panel">
        <h2>Identitas dari Sesi</h2>
        <dl class="result-list">
            <dt>ID Pengguna</dt>
            <dd>#<?= (int)$sessionUser['id']; ?></dd>
            <dt>Nama Lengkap</dt>
            <dd><?= e($sessionUser['nama']); ?></dd>
            <dt>Alamat Email</dt>
            <dd><?= e($sessionUser['email']); ?></dd>
            <dt>Role Akses</dt>
            <dd>
                <span class="role-badge role-<?= $sessionUser['role'] === 'admin' ? 'admin' : 'user'; ?>"><?= e($sessionUser['role']); ?></span>
            </dd>
            <?php if ($dbUser !== null && !empty($dbUser['created_at'])): ?>
                <dt>Terdaftar Sejak</dt>
                <dd><?= e($dbUser['created_at']); ?></dd>
            <?php endif; ?>
        </dl>
    </section>

    <section class="panel">
        <h2>Audit Keamanan Sesi</h2>
        <dl class="result-list">
            <dt>Key pada <code>$_SESSION['user']</code></dt>
            <dd><code><?= e(implode(', ', $sessionKeys)); ?></code></dd>
            <dt>Password di Sesi</dt>
            <dd><?= $containsHash ? 'Terdeteksi (tidak aman)' : 'Tidak disimpan (aman)'; ?></dd>
            <dt>Izin Rute Admin</dt>
            <dd><?= Auth::isRole('admin') ? 'Diizinkan membuka /admin/kelola' : 'Dibatasi (HTTP 403 pada /admin/kelola)'; ?></dd>
        </dl>
    </section>
</div>

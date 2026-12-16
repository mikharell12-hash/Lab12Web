<?php
$activeUser = Auth::user();
$currentRole = $activeUser['role'] ?? 'tamu';
$neededRole = $requiredRole ?? 'admin';
?>
<section class="panel error-panel" aria-labelledby="heading-403">
    <p class="error-code">HTTP 403</p>
    <h1 id="heading-403">Anda tidak memiliki hak akses</h1>
    <p class="page-lead">
        Rute <code>/<?= e($routeKey ?? 'admin/kelola'); ?></code> hanya dapat dibuka oleh akun dengan role <code><?= e($neededRole); ?></code>.
        Akun Anda saat ini masuk dengan role <code><?= e($currentRole); ?></code> sehingga server menolak permintaan ini.
    </p>
    <div class="form-actions">
        <a href="<?= e(url('dashboard/index')); ?>" class="btn btn-primary">Kembali ke Dashboard</a>
        <a href="<?= e(url('artikel/index')); ?>" class="btn btn-secondary">Buka Daftar Artikel</a>
    </div>
</section>

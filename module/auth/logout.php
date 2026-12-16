<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Permintaan logout tidak valid.');
        redirectTo('dashboard/index');
    }

    Auth::logout();
    redirectTo('auth/login?logged_out=1');
}

if (!Auth::check()) {
    redirectTo('auth/login');
}

$pageTitle = 'Konfirmasi Logout';
$user = Auth::user();
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Konfirmasi Logout</h1>
        <p class="page-lead">Operasi logout dijalankan melalui metode <code>POST</code> dengan token CSRF untuk mengakhiri sesi secara aman.</p>
    </div>
</div>

<section class="panel panel-auth">
    <p>Anda sedang masuk sebagai <strong><?= e($user['nama']); ?></strong> (<code><?= e($user['email']); ?></code>). Tekan tombol di bawah untuk menghapus data sesi dan cookie sesi.</p>
    <form method="post" action="<?= e(url('auth/logout')); ?>" class="form-actions">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
        <button type="submit" class="btn btn-danger">Ya, Logout Sekarang</button>
        <a href="<?= e(url('dashboard/index')); ?>" class="btn btn-secondary">Kembali ke Dashboard</a>
    </form>
</section>

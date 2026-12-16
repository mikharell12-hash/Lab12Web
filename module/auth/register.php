<?php
if (Auth::check()) {
    setFlash('success', 'Anda sudah login. Logout terlebih dahulu untuk mendaftarkan akun baru.');
    redirectTo('dashboard/index');
}

$pageTitle = 'Registrasi Pengguna';
$errors = [];
$successMessage = '';
$values = [
    'nama' => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db instanceof Database) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $values['nama'] = trim((string)($_POST['nama'] ?? ''));
        $values['email'] = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $konfirmasi = (string)($_POST['konfirmasi'] ?? '');

        if ($values['nama'] === '') {
            $errors['nama'] = 'Nama lengkap wajib diisi.';
        }
        if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Masukkan alamat email yang valid.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        }
        if ($konfirmasi === '' || $password !== $konfirmasi) {
            $errors['konfirmasi'] = 'Konfirmasi password tidak sama.';
        }

        if (empty($errors)) {
            try {
                if ($db->findUserByEmail($values['email']) !== null) {
                    $errors['email'] = 'Email sudah terdaftar.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    if ($db->registerUser($values['nama'], $values['email'], $hash)) {
                        $successMessage = 'Registrasi berhasil. Silakan login menggunakan akun yang baru dibuat.';
                        $values['nama'] = '';
                        $values['email'] = '';
                    } else {
                        $errors['form'] = 'Registrasi gagal. Silakan coba kembali.';
                    }
                }
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $errors['form'] = 'Terjadi kesalahan pada proses registrasi.';
            }
        }
    }
}

$form = new Form(url('auth/register'), 'Daftar Akun');
$form->setCsrfToken(csrfToken());
$form->addField('nama', 'Nama Lengkap', 'text', [], true, $values['nama'], [
    'placeholder' => 'Nama lengkap Anda',
    'autocomplete' => 'name',
]);
$form->addField('email', 'Alamat Email', 'email', [], true, $values['email'], [
    'placeholder' => 'nama@kampus.ac.id',
    'autocomplete' => 'email',
]);
$form->addField('password', 'Password', 'password', [], true, '', [
    'placeholder' => 'Minimal 8 karakter',
    'minlength' => '8',
    'autocomplete' => 'new-password',
    'help' => 'Password di-hash menggunakan password_hash() sebelum disimpan ke database.',
]);
$form->addField('konfirmasi', 'Konfirmasi Password', 'password', [], true, '', [
    'placeholder' => 'Ulangi password yang sama',
    'minlength' => '8',
    'autocomplete' => 'new-password',
]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Registrasi Pengguna</h1>
        <p class="page-lead">Buat akun baru untuk mengakses dashboard dan pengelolaan data. Akun publik selalu diberikan role <code>user</code> secara otomatis.</p>
    </div>
</div>

<section class="panel panel-auth">
    <?php if ($successMessage !== ''): ?>
        <div class="alert alert-success" role="status">
            <strong><?= e($successMessage); ?></strong>
            <div class="form-actions">
                <a href="<?= e(url('auth/login')); ?>" class="btn btn-primary btn-sm">Lanjut ke Halaman Login</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Registrasi ditolak:</strong> <?= e($errors['form'] ?? ($errors['email'] ?? 'Periksa data yang ditandai di bawah.')); ?>
        </div>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <p class="auth-switch-link">
        Sudah memiliki akun? <a href="<?= e(url('auth/login')); ?>">Login di sini</a>
    </p>
</section>

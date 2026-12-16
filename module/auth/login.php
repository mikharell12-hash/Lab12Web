<?php
if (Auth::check()) {
    redirectTo('dashboard/index');
}

$pageTitle = 'Login Pengguna';
$errors = [];
$emailValue = '';
$logoutNotice = (isset($_GET['logged_out']) && $_GET['logged_out'] === '1')
    ? 'Anda telah logout. Sesi berhasil diakhiri.'
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db instanceof Database) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $emailValue = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($emailValue === '' || $password === '') {
            $errors['form'] = 'Email atau password tidak sesuai.';
        } else {
            try {
                $user = $db->findUserByEmail($emailValue);
                if ($user !== null && password_verify($password, $user['password_hash'])) {
                    Auth::login($user);
                    setFlash('success', 'Login berhasil. Selamat datang, ' . $user['nama'] . '.');
                    redirectTo('dashboard/index');
                }
                // Keep login errors generic so unregistered emails cannot be enumerated.
                $errors['form'] = 'Email atau password tidak sesuai.';
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $errors['form'] = 'Terjadi kesalahan saat memproses login.';
            }
        }
    }
}

$form = new Form(url('auth/login'), 'Masuk ke Aplikasi');
$form->setCsrfToken(csrfToken());
$form->addField('email', 'Alamat Email', 'email', [], true, $emailValue, [
    'placeholder' => 'nama@kampus.ac.id',
    'autocomplete' => 'email',
]);
$form->addField('password', 'Password', 'password', [], true, '', [
    'placeholder' => 'Masukkan password akun Anda',
    'autocomplete' => 'current-password',
]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Login Pengguna</h1>
        <p class="page-lead">Masuk menggunakan akun terdaftar untuk membuka dashboard, halaman profil, dan operasi perubahan data CRUD.</p>
    </div>
</div>

<section class="panel panel-auth">
    <?php if ($logoutNotice !== ''): ?>
        <div class="alert alert-success" role="status">
            <?= e($logoutNotice); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors['form'])): ?>
        <div class="alert alert-error" role="alert">
            <strong>Login gagal:</strong> <?= e($errors['form']); ?>
        </div>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <p class="auth-switch-link">
        Belum punya akun? <a href="<?= e(url('auth/register')); ?>">Registrasi akun baru</a>
    </p>
</section>

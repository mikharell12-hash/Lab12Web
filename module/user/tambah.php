<?php
$pageTitle = 'Tambah Pengguna';
$errors = [];
$roleOptions = [
    'user' => 'User',
    'admin' => 'Admin',
];
$values = [
    'nama' => '',
    'email' => '',
    'role' => 'user',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db instanceof Database) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Sesi formulir tidak valid.';
    } else {
        $values['nama'] = trim((string)($_POST['nama'] ?? ''));
        $values['email'] = trim((string)($_POST['email'] ?? ''));
        $values['role'] = trim((string)($_POST['role'] ?? 'user'));
        $password = (string)($_POST['password'] ?? '');

        if ($values['nama'] === '') {
            $errors['nama'] = 'Nama lengkap wajib diisi.';
        }
        if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        }
        if (!isset($roleOptions[$values['role']])) {
            $errors['role'] = 'Pilih peran pengguna yang tersedia.';
        }

        if (empty($errors)) {
            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $db->insertUser($values['nama'], $values['email'], $values['role'], $hash);
                setFlash('success', 'Pengguna baru berhasil disimpan.');
                redirectTo('user/index');
            } catch (mysqli_sql_exception $e) {
                error_log($e->getMessage());
                $errors['email'] = 'Email ini sudah terdaftar di database.';
            }
        }
    }
}

$form = new Form(url('user/tambah'), 'Simpan Pengguna');
$form->setCsrfToken(csrfToken());
$form->setCancelUrl(url('user/index'), 'Kembali');
$form->addField('nama', 'Nama Lengkap', 'text', [], true, $values['nama'], ['placeholder' => 'Nama lengkap pengguna']);
$form->addField('email', 'Alamat Email', 'email', [], true, $values['email'], ['placeholder' => 'nama@kampus.ac.id']);
$form->addField('password', 'Password', 'password', [], true, '', ['placeholder' => 'Minimal 8 karakter', 'minlength' => '8']);
$form->addField('role', 'Peran', 'select', $roleOptions, true, $values['role']);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Tambah Pengguna</h1>
        <p class="page-lead">Integrasi class <code>Form</code> dan <code>Database::insertUser()</code> dengan hashing password.</p>
    </div>
</div>

<section class="panel panel-narrow">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Gagal menyimpan:</strong> <?= e($errors['form'] ?? 'Periksa kolom yang ditandai.'); ?>
        </div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

<?php
$pageTitle = 'Ubah Pengguna';
$id = (int)($routeParam ?? ($_GET['id'] ?? 0));
$user = ($db instanceof Database && $id > 0) ? $db->getUserById($id) : null;

if ($user === null) {
    setFlash('error', 'Data pengguna tidak ditemukan.');
    redirectTo('user/index');
}

$errors = [];
$roleOptions = [
    'user' => 'User',
    'admin' => 'Admin',
];
$values = [
    'nama' => $user['nama'],
    'email' => $user['email'],
    'role' => isset($roleOptions[$user['role']]) ? $user['role'] : 'user',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Sesi formulir tidak valid.';
    } else {
        $values['nama'] = trim((string)($_POST['nama'] ?? ''));
        $values['email'] = trim((string)($_POST['email'] ?? ''));
        $values['role'] = trim((string)($_POST['role'] ?? 'user'));
        $newPassword = (string)($_POST['password'] ?? '');

        if ($values['nama'] === '') {
            $errors['nama'] = 'Nama lengkap wajib diisi.';
        }
        if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if (!isset($roleOptions[$values['role']])) {
            $errors['role'] = 'Pilih peran yang valid.';
        }
        if ($newPassword !== '' && strlen($newPassword) < 8) {
            $errors['password'] = 'Password baru minimal 8 karakter.';
        }

        if (empty($errors)) {
            try {
                $db->updateUser($id, $values['nama'], $values['email'], $values['role']);
                if ($newPassword !== '') {
                    $db->updateUserPassword($id, password_hash($newPassword, PASSWORD_DEFAULT));
                }
                setFlash('success', 'Data pengguna berhasil diperbarui.');
                redirectTo('user/index');
            } catch (mysqli_sql_exception $e) {
                error_log($e->getMessage());
                $errors['email'] = 'Email sudah digunakan oleh pengguna lain.';
            }
        }
    }
}

$form = new Form(url('user/ubah/' . $id), 'Simpan Perubahan');
$form->setCsrfToken(csrfToken());
$form->setCancelUrl(url('user/index'), 'Kembali');
$form->addField('nama', 'Nama Lengkap', 'text', [], true, $values['nama']);
$form->addField('email', 'Alamat Email', 'email', [], true, $values['email']);
$form->addField('role', 'Peran', 'select', $roleOptions, true, $values['role']);
$form->addField('password', 'Password Baru (opsional)', 'password', [], false, '', [
    'placeholder' => 'Kosongkan jika tidak ingin mengubah password',
    'minlength' => '8',
]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Ubah Pengguna #<?= (int)$id; ?></h1>
        <p class="page-lead">Memperbarui data pengguna menggunakan class <code>Form</code> dan <code>Database::updateUser()</code>.</p>
    </div>
</div>

<section class="panel panel-narrow">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Gagal memperbarui:</strong> <?= e($errors['form'] ?? 'Periksa kolom yang ditandai.'); ?>
        </div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

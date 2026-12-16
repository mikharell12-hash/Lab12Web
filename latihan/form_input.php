<?php
require_once __DIR__ . '/../class/Form.php';

$submitted = false;
$errors = [];
$values = [
    'nama' => '',
    'email' => '',
    'tanggal_lahir' => '2005-05-12',
    'jenis_kelamin' => 'L',
    'agama' => 'Islam',
    'hobi' => ['Coding'],
    'alamat' => 'Jl. Kampus Informatika No. 10, Cikarang',
];
$hasil = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['nama'] = trim($_POST['nama'] ?? '');
    $values['email'] = trim($_POST['email'] ?? '');
    $pass = (string)($_POST['pass'] ?? '');
    $values['tanggal_lahir'] = trim($_POST['tanggal_lahir'] ?? '');
    $values['jenis_kelamin'] = trim($_POST['jenis_kelamin'] ?? '');
    $values['agama'] = trim($_POST['agama'] ?? '');
    $values['hobi'] = isset($_POST['hobi']) && is_array($_POST['hobi']) ? array_values($_POST['hobi']) : [];
    $values['alamat'] = trim($_POST['alamat'] ?? '');

    if ($values['nama'] === '') {
        $errors['nama'] = 'Nama lengkap wajib diisi.';
    }
    if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Masukkan alamat email yang valid.';
    }
    if (strlen($pass) < 6) {
        $errors['pass'] = 'Password minimal 6 karakter.';
    }
    if ($values['tanggal_lahir'] === '') {
        $errors['tanggal_lahir'] = 'Tanggal lahir wajib dipilih.';
    }
    if (!in_array($values['jenis_kelamin'], ['L', 'P'], true)) {
        $errors['jenis_kelamin'] = 'Pilih salah satu jenis kelamin.';
    }
    if ($values['alamat'] === '') {
        $errors['alamat'] = 'Alamat lengkap wajib diisi.';
    }

    if (empty($errors)) {
        $submitted = true;
        $hasil = $values;
        $hasil['panjang_password'] = strlen($pass);
    }
}

$form = new Form('', 'Kirim Data Mahasiswa');
$form->addField('nama', 'Nama Lengkap', 'text', [], true, $values['nama'], ['placeholder' => 'Nama lengkap mahasiswa']);
$form->addField('email', 'Email', 'email', [], true, $values['email'], ['placeholder' => 'nama@kampus.ac.id']);
$form->addField('pass', 'Password', 'password', [], true, '', ['placeholder' => 'Minimal 6 karakter', 'help' => 'Password tidak ditampilkan kembali dalam teks terbuka.']);
$form->addField('tanggal_lahir', 'Tanggal Lahir', 'date', [], true, $values['tanggal_lahir']);
$form->addField('jenis_kelamin', 'Jenis Kelamin', 'radio', [
    'L' => 'Laki-laki',
    'P' => 'Perempuan',
], true, $values['jenis_kelamin']);
$form->addField('agama', 'Agama', 'select', [
    'Islam' => 'Islam',
    'Kristen' => 'Kristen',
    'Katolik' => 'Katolik',
    'Hindu' => 'Hindu',
    'Budha' => 'Budha',
], true, $values['agama']);
$form->addField('hobi', 'Hobi', 'checkbox', [
    'Membaca' => 'Membaca',
    'Coding' => 'Coding',
    'Traveling' => 'Traveling',
    'Fotografi' => 'Fotografi',
], false, $values['hobi'], ['help' => 'Anda dapat memilih lebih dari satu hobi.']);
$form->addField('alamat', 'Alamat Lengkap', 'textarea', [], true, $values['alamat'], ['rows' => 4]);
$form->setErrors($errors);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2: Class Form Dinamis | Lab10Web</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="standalone-body">
<header class="standalone-header">
    <div class="standalone-wrap">
        <a href="../artikel/index" class="brand-wordmark">Lab10Web</a>
        <nav aria-label="Navigasi Latihan Mandiri" class="standalone-nav">
            <a href="mobil.php">Mobil</a>
            <a href="mahasiswa.php">Mahasiswa</a>
            <a href="produk.php">Produk</a>
            <a href="form_input.php" aria-current="page">Form</a>
            <a href="uji_database.php">Database</a>
            <a href="integrasi_form_db.php">Form + DB</a>
            <a href="../artikel/index">Aplikasi Modular</a>
        </nav>
    </div>
</header>

<main class="standalone-main">
    <div class="standalone-wrap">
        <div class="page-head">
            <h1>Praktik 4 &amp; Latihan 2: Class Form Dinamis</h1>
            <p class="page-lead">Mencakup input <code>text</code>, <code>email</code>, <code>password</code>, <code>date</code>, <code>radio</code>, <code>select</code>, <code>checkbox</code> multi-nilai, <code>textarea</code>, atribut <code>required</code>, nilai default, dan escaping HTML pada hasil POST.</p>
        </div>

        <div class="split-layout">
            <section class="panel">
                <h2>Form Input Mahasiswa</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error" role="alert">
                        <strong>Validasi gagal:</strong> Lengkapi field yang ditandai sebelum mengirim ulang.
                    </div>
                <?php endif; ?>
                <?php $form->displayForm(); ?>
            </section>

            <section class="panel">
                <h2>Hasil Penerima POST</h2>
                <?php if ($submitted && $hasil !== null): ?>
                    <div class="alert alert-success" role="status">
                        <strong>Data diterima:</strong> Seluruh nilai ditampilkan kembali setelah proses <code>htmlspecialchars()</code>.
                    </div>
                    <dl class="result-list">
                        <dt>Nama Lengkap</dt>
                        <dd><?= htmlspecialchars($hasil['nama'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        <dt>Email</dt>
                        <dd><?= htmlspecialchars($hasil['email'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        <dt>Password</dt>
                        <dd>Tersimpan aman (<?= (int)$hasil['panjang_password']; ?> karakter)</dd>
                        <dt>Tanggal Lahir</dt>
                        <dd><?= htmlspecialchars($hasil['tanggal_lahir'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        <dt>Jenis Kelamin</dt>
                        <dd><?= $hasil['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?></dd>
                        <dt>Agama</dt>
                        <dd><?= htmlspecialchars($hasil['agama'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        <dt>Hobi (Checkbox Multi-Nilai)</dt>
                        <dd><?= !empty($hasil['hobi']) ? htmlspecialchars(implode(', ', $hasil['hobi']), ENT_QUOTES, 'UTF-8') : 'Tidak ada hobi dipilih'; ?></dd>
                        <dt>Alamat Lengkap</dt>
                        <dd><?= nl2br(htmlspecialchars($hasil['alamat'], ENT_QUOTES, 'UTF-8')); ?></dd>
                    </dl>
                <?php else: ?>
                    <div class="empty-state">
                        <h3>Belum ada data POST</h3>
                        <p>Isi formulir di samping lalu tekan tombol <strong>Kirim Data Mahasiswa</strong> untuk menguji setiap tipe field termasuk checkbox multi-nilai.</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

<footer class="standalone-footer">
    <div class="standalone-wrap">
        <p>Praktikum 10: PHP OOP dan Framework Modular (Alleizandro Lim, 312510395, I252A)</p>
    </div>
</footer>
<script src="../assets/js/app.js" defer></script>
</body>
</html>

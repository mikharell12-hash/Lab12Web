<?php
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

$pesan = '';
$tipe = 'success';
$errors = [];
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '') {
        $errors['nama'] = 'Nama lengkap wajib diisi.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email wajib valid.';
    }

    if (!empty($errors)) {
        $pesan = 'Nama wajib diisi dan email harus valid.';
        $tipe = 'error';
    } else {
        try {
            $db = new Database();
            $ok = $db->insertUser($nama, $email, 'Operator');
            $db->close();
            if ($ok) {
                $pesan = 'Data berhasil disimpan ke database latihan_oop.';
                $tipe = 'success';
                $nama = '';
                $email = '';
            } else {
                $pesan = 'Data gagal disimpan.';
                $tipe = 'error';
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $pesan = 'Email sudah terdaftar atau terjadi kesalahan penyimpanan.';
            $tipe = 'error';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Terjadi kesalahan saat menghubungi database.';
            $tipe = 'error';
        }
    }
}

$form = new Form('', 'Simpan Pengguna');
$form->addField('nama', 'Nama Lengkap', 'text', [], true, $nama, ['placeholder' => 'Nama lengkap pengguna']);
$form->addField('email', 'Email', 'email', [], true, $email, ['placeholder' => 'pengguna@kampus.ac.id']);
$form->setErrors($errors);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktik 6: Integrasi Form dan Database | Lab10Web</title>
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
            <a href="form_input.php">Form</a>
            <a href="uji_database.php">Database</a>
            <a href="integrasi_form_db.php" aria-current="page">Form + DB</a>
            <a href="../artikel/index">Aplikasi Modular</a>
        </nav>
    </div>
</header>

<main class="standalone-main">
    <div class="standalone-wrap">
        <div class="page-head">
            <h1>Praktik 6: Integrasi Class Form dan Database</h1>
            <p class="page-lead">Class <code>Form</code> membangun elemen input sementara class <code>Database</code> menyimpan data via prepared statement setelah validasi POST di sisi server.</p>
        </div>

        <section class="panel panel-narrow">
            <h2>Form Input User (OOP)</h2>
            <?php if ($pesan !== ''): ?>
                <div class="alert alert-<?= $tipe === 'error' ? 'error' : 'success'; ?>" role="status">
                    <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
            <?php $form->displayForm(); ?>
        </section>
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

<?php
require_once __DIR__ . '/../class/Mahasiswa.php';

$mhs1 = new Mahasiswa('312510395', 'Alleizandro Lim', 'Teknik Informatika');
$mhs2 = new Mahasiswa('312510402', 'Nadia Putri', 'Sistem Informasi');
$mhs3 = new Mahasiswa('312510418', 'Dimas Saputra', 'Teknik Komputer');

$prodiAwalMhs2 = $mhs2->getDataArray()['programStudi'];
$mhs2->ubahProgramStudi('Rekayasa Perangkat Lunak');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 1: Class Mahasiswa | Lab10Web</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="standalone-body">
<header class="standalone-header">
    <div class="standalone-wrap">
        <a href="../artikel/index" class="brand-wordmark">Lab10Web</a>
        <nav aria-label="Navigasi Latihan Mandiri" class="standalone-nav">
            <a href="mobil.php">Mobil</a>
            <a href="mahasiswa.php" aria-current="page">Mahasiswa</a>
            <a href="produk.php">Produk</a>
            <a href="form_input.php">Form</a>
            <a href="uji_database.php">Database</a>
            <a href="integrasi_form_db.php">Form + DB</a>
            <a href="../artikel/index">Aplikasi Modular</a>
        </nav>
    </div>
</header>

<main class="standalone-main">
    <div class="standalone-wrap">
        <div class="page-head">
            <h1>Latihan 1: Class Mahasiswa dan Independensi Object</h1>
            <p class="page-lead">Tiga object <code>Mahasiswa</code> diinstansiasi melalui constructor. Method <code>ubahProgramStudi()</code> dipanggil hanya pada <code>$mhs2</code>.</p>
        </div>

        <section class="panel">
            <h2>Hasil Method <code>tampilkanData()</code></h2>
            <div class="object-grid">
                <article class="object-box">
                    <h3>Object <code>$mhs1</code></h3>
                    <p><?php $mhs1->tampilkanData(); ?></p>
                </article>
                <article class="object-box object-box-highlight">
                    <h3>Object <code>$mhs2</code> (diubah)</h3>
                    <p><?php $mhs2->tampilkanData(); ?></p>
                    <p class="field-help">Sebelumnya: <?= htmlspecialchars($prodiAwalMhs2, ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
                <article class="object-box">
                    <h3>Object <code>$mhs3</code></h3>
                    <p><?php $mhs3->tampilkanData(); ?></p>
                </article>
            </div>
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

<?php
require_once __DIR__ . '/../class/Mobil.php';

$mobilA = new Mobil();
$mobilB = new Mobil('Hijau', 'Toyota', 250000000);

$awalA = $mobilA->getInfoArray();
$mobilA->gantiWarna('Merah');
$sesudahA = $mobilA->getInfoArray();
$infoB = $mobilB->getInfoArray();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktik Class Mobil | Lab10Web</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="standalone-body">
<header class="standalone-header">
    <div class="standalone-wrap">
        <a href="../artikel/index" class="brand-wordmark">Lab10Web</a>
        <nav aria-label="Navigasi Latihan Mandiri" class="standalone-nav">
            <a href="mobil.php" aria-current="page">Mobil</a>
            <a href="mahasiswa.php">Mahasiswa</a>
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
            <h1>Praktik 2.2: Class dan Object Mobil</h1>
            <p class="page-lead">Dua object berbeda dibuat dari cetak biru class <code>Mobil</code>. Perubahan warna pada <code>$mobilA</code> tidak mengubah property milik <code>$mobilB</code>.</p>
        </div>

        <section class="panel">
            <h2>Output Method <code>tampilkanInfo()</code></h2>
            <div class="object-grid">
                <article class="object-box">
                    <h3>1. Mobil pertama (awal)</h3>
                    <p>Merk: <?= htmlspecialchars($awalA['merk'], ENT_QUOTES, 'UTF-8'); ?><br>
                    Warna: <?= htmlspecialchars($awalA['warna'], ENT_QUOTES, 'UTF-8'); ?><br>
                    Harga: Rp <?= number_format($awalA['harga'], 0, ',', '.'); ?></p>
                </article>
                <article class="object-box object-box-highlight">
                    <h3>2. Mobil pertama setelah <code>gantiWarna("Merah")</code></h3>
                    <p><?php $mobilA->tampilkanInfo(); ?></p>
                </article>
                <article class="object-box">
                    <h3>3. Mobil kedua (tetap independen)</h3>
                    <p><?php $mobilB->tampilkanInfo(); ?></p>
                </article>
            </div>
        </section>

        <section class="panel">
            <h2>Ringkasan Pengujian Independensi Object</h2>
            <p>Nilai <code>$mobilA</code> berubah dari <strong><?= htmlspecialchars($awalA['warna'], ENT_QUOTES, 'UTF-8'); ?></strong> menjadi <strong><?= htmlspecialchars($sesudahA['warna'], ENT_QUOTES, 'UTF-8'); ?></strong>, sedangkan <code>$mobilB</code> tetap berwarna <strong><?= htmlspecialchars($infoB['warna'], ENT_QUOTES, 'UTF-8'); ?></strong>. Property disimpan sebagai <code>private</code> sehingga perubahan wajib melalui method <code>gantiWarna()</code>.</p>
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

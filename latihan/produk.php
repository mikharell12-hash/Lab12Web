<?php
require_once __DIR__ . '/../class/Produk.php';

$produk1 = new Produk('PRD-001', 'Laptop ASUS VivoBook 14', 7650000, 4);
$produk2 = new Produk('PRD-002', 'Keyboard Mekanik 75%', 480000, 15);

$sebelum1 = $produk1->getInfoArray();
$produk1->ubahHarga(7450000);
$produk1->tambahStok(3);
$ujiNegatif = $produk2->ubahHarga(-50000);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengayaan A: Class Produk | Lab10Web</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="standalone-body">
<header class="standalone-header">
    <div class="standalone-wrap">
        <a href="../artikel/index" class="brand-wordmark">Lab10Web</a>
        <nav aria-label="Navigasi Latihan Mandiri" class="standalone-nav">
            <a href="mobil.php">Mobil</a>
            <a href="mahasiswa.php">Mahasiswa</a>
            <a href="produk.php" aria-current="page">Produk</a>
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
            <h1>Pengayaan A: Class Produk dengan Visibility Private</h1>
            <p class="page-lead">Property <code>kode</code>, <code>nama</code>, <code>harga</code>, dan <code>stok</code> dijaga dengan visibility <code>private</code> agar hanya berubah lewat method tervalidasi.</p>
        </div>

        <section class="panel">
            <h2>Pengujian <code>ubahHarga()</code> dan <code>tambahStok()</code></h2>
            <div class="object-grid">
                <article class="object-box">
                    <h3><code>$produk1</code> Sebelum Perubahan</h3>
                    <p>Kode: <?= htmlspecialchars($sebelum1['kode'], ENT_QUOTES, 'UTF-8'); ?><br>
                    Nama: <?= htmlspecialchars($sebelum1['nama'], ENT_QUOTES, 'UTF-8'); ?><br>
                    Harga: Rp <?= number_format($sebelum1['harga'], 0, ',', '.'); ?><br>
                    Stok: <?= (int)$sebelum1['stok']; ?> unit</p>
                </article>
                <article class="object-box object-box-highlight">
                    <h3><code>$produk1</code> Setelah <code>ubahHarga(7450000)</code> &amp; <code>tambahStok(3)</code></h3>
                    <p><?php $produk1->tampilkanInfo(); ?></p>
                </article>
                <article class="object-box">
                    <h3><code>$produk2</code> (Tolak Harga Negatif)</h3>
                    <p><?php $produk2->tampilkanInfo(); ?></p>
                    <p class="field-help">Hasil <code>ubahHarga(-50000)</code>: <?= $ujiNegatif ? 'diterima' : 'ditolak (false)'; ?>.</p>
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

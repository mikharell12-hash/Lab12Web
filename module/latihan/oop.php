<?php
$pageTitle = 'Laboratorium Class OOP';

$mobilA = new Mobil();
$mobilB = new Mobil('Hijau', 'Toyota', 250000000);
$warnaAwalA = $mobilA->getInfoArray()['warna'];
$mobilA->gantiWarna('Merah');

$mhs1 = new Mahasiswa('312510395', 'Alleizandro Lim', 'Teknik Informatika');
$mhs2 = new Mahasiswa('312510402', 'Nadia Putri', 'Sistem Informasi');
$mhs3 = new Mahasiswa('312510418', 'Dimas Saputra', 'Teknik Komputer');
$mhs2->ubahProgramStudi('Rekayasa Perangkat Lunak');

$produk1 = new Produk('PRD-001', 'Laptop ASUS VivoBook 14', 7650000, 4);
$produk2 = new Produk('PRD-002', 'Keyboard Mekanik 75%', 480000, 15);
$produk1->ubahHarga(7450000);
$produk1->tambahStok(3);
$ujiHargaNegatif = $produk2->ubahHarga(-10000);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Laboratorium Class OOP</h1>
        <p class="page-lead">Demonstrasi langsung <code>class/Mobil.php</code> (Bagian 2.2), <code>class/Mahasiswa.php</code> (Latihan 1), dan <code>class/Produk.php</code> (Pengayaan A).</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= e(url('latihan/mobil.php')); ?>" class="btn btn-secondary">Buka Versi Mandiri</a>
    </div>
</div>

<section class="panel">
    <h2>1. Class Mobil (Bagian 2.2)</h2>
    <p class="page-lead">Property <code>$warna</code> pada <code>$mobilA</code> diubah dari <?= e($warnaAwalA); ?> ke Merah melalui <code>gantiWarna()</code> tanpa memengaruhi <code>$mobilB</code>.</p>
    <div class="object-grid">
        <article class="object-box object-box-highlight">
            <h3><code>$mobilA</code> (setelah ubah warna)</h3>
            <p><?php $mobilA->tampilkanInfo(); ?></p>
        </article>
        <article class="object-box">
            <h3><code>$mobilB</code> (tetap independen)</h3>
            <p><?php $mobilB->tampilkanInfo(); ?></p>
        </article>
    </div>
</section>

<section class="panel">
    <h2>2. Class Mahasiswa (Latihan 1)</h2>
    <p class="page-lead">Tiga object diinstansiasi melalui constructor; hanya <code>$mhs2</code> yang diubah dengan <code>ubahProgramStudi()</code>.</p>
    <div class="object-grid">
        <article class="object-box">
            <h3><code>$mhs1</code></h3>
            <p><?php $mhs1->tampilkanData(); ?></p>
        </article>
        <article class="object-box object-box-highlight">
            <h3><code>$mhs2</code> (prodi diperbarui)</h3>
            <p><?php $mhs2->tampilkanData(); ?></p>
        </article>
        <article class="object-box">
            <h3><code>$mhs3</code></h3>
            <p><?php $mhs3->tampilkanData(); ?></p>
        </article>
    </div>
</section>

<section class="panel">
    <h2>3. Class Produk (Pengayaan A)</h2>
    <p class="page-lead">Visibility <code>private</code> melindungi property <code>harga</code> dan <code>stok</code> agar perubahan hanya berjalan lewat method tervalidasi.</p>
    <div class="object-grid">
        <article class="object-box object-box-highlight">
            <h3><code>$produk1</code> (harga &amp; stok diperbarui)</h3>
            <p><?php $produk1->tampilkanInfo(); ?></p>
        </article>
        <article class="object-box">
            <h3><code>$produk2</code> (validasi harga negatif)</h3>
            <p><?php $produk2->tampilkanInfo(); ?></p>
            <p class="field-help">Hasil <code>ubahHarga(-10000)</code>: <?= $ujiHargaNegatif ? 'diterima' : 'ditolak (false)'; ?>.</p>
        </article>
    </div>
</section>

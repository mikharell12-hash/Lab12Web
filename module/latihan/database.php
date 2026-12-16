<?php
$pageTitle = 'Laboratorium Class Database';
$users = ($db instanceof Database) ? $db->getAllUsers() : [];
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Laboratorium Class Database (Latihan 3)</h1>
        <p class="page-lead">Status koneksi MySQLi pada <code>class/Database.php</code>, konfigurasi <code>config.php</code>, serta ringkasan keamanan prepared statement.</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= e(url('latihan/uji_database.php')); ?>" class="btn btn-secondary">Buka Uji Mandiri</a>
        <a href="<?= e(url('user/tambah')); ?>" class="btn btn-primary">Uji Tambah User</a>
    </div>
</div>

<?php if ($db instanceof Database): ?>
    <div class="alert alert-success" role="status">
        <strong>Koneksi database berhasil.</strong> Terhubung ke <code>latihan_oop</code> (MySQL/MariaDB <?= e($db->getServerInfo()); ?>) dengan charset <code>utf8mb4</code>.
    </div>
<?php endif; ?>

<div class="split-layout">
    <section class="panel">
        <h2>Method pada <code>class/Database.php</code></h2>
        <dl class="result-list">
            <dt><code>__construct()</code></dt>
            <dd>Membaca <code>config.php</code>, membuka koneksi MySQLi, dan mengatur <code>utf8mb4</code>.</dd>
            <dt><code>get()</code></dt>
            <dd>Membaca baris tabel ter-whitelist dengan parameter binding aman.</dd>
            <dt><code>insert()</code></dt>
            <dd>Menyisipkan data dengan placeholder <code>?</code> dan validasi nama tabel/kolom.</dd>
            <dt><code>update()</code></dt>
            <dd>Memperbarui kolom ter-whitelist menggunakan <code>prepare()</code> dan <code>bind_param()</code>.</dd>
            <dt><code>delete()</code></dt>
            <dd>Menghapus baris berdasarkan kunci dengan prepared statement.</dd>
            <dt><code>getAllUsers()</code></dt>
            <dd>Mengembalikan seluruh data tabel <code>users</code> (saat ini <?= count($users); ?> baris).</dd>
        </dl>
    </section>

    <section class="panel">
        <h2>Mengapa Input Tidak Boleh Digabung ke String SQL</h2>
        <p>Menggabungkan input pengguna secara langsung ke string SQL memungkinkan tanda kutip seperti <code>' OR '1'='1</code> mengubah struktur perintah query (SQL injection). Penyerang dapat membaca data terlarang, melewati validasi, atau menghapus isi tabel.</p>
        <p>Pada <code>class/Database.php</code>, setiap nilai input dikirim terpisah melalui <code>prepare()</code> dan <code>bind_param()</code>, sedangkan nama tabel dan kolom dibatasi melalui konstanta whitelist <code>ALLOWED_TABLES</code>.</p>
    </section>
</div>

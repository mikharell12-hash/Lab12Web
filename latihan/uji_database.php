<?php
require_once __DIR__ . '/../class/Database.php';

$statusKoneksi = '';
$serverInfo = '';
$pesanAksi = '';
$tipeAksi = 'success';
$users = [];
$dbError = '';

try {
    $db = new Database();
    $statusKoneksi = 'Koneksi database latihan_oop berhasil.';
    $serverInfo = $db->getServerInfo();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $aksi = $_POST['aksi'] ?? '';
        if ($aksi === 'tambah') {
            $nama = trim($_POST['nama'] ?? '');
            $email = trim($_POST['email'] ?? '');
            if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesanAksi = 'Nama wajib diisi dan email harus menggunakan format valid.';
                $tipeAksi = 'error';
            } else {
                try {
                    $db->insertUser($nama, $email, 'Mahasiswa');
                    $pesanAksi = 'Pengguna baru berhasil disimpan melalui prepared statement.';
                    $tipeAksi = 'success';
                } catch (mysqli_sql_exception $e) {
                    $pesanAksi = 'Gagal menyimpan data: email mungkin sudah terdaftar.';
                    $tipeAksi = 'error';
                }
            }
        } elseif ($aksi === 'hapus') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $db->deleteUser($id);
                $pesanAksi = 'Data pengguna dengan ID #' . $id . ' berhasil dihapus.';
                $tipeAksi = 'success';
            }
        }
    }

    $users = $db->getAllUsers();
    $db->close();
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 3: Class Database MySQLi | Lab10Web</title>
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
            <a href="uji_database.php" aria-current="page">Database</a>
            <a href="integrasi_form_db.php">Form + DB</a>
            <a href="../artikel/index">Aplikasi Modular</a>
        </nav>
    </div>
</header>

<main class="standalone-main">
    <div class="standalone-wrap">
        <div class="page-head">
            <h1>Praktik 5 &amp; Latihan 3: Class Database (MySQLi)</h1>
            <p class="page-lead">Menguji koneksi ke database <code>latihan_oop</code>, membaca seluruh baris tabel <code>users</code>, serta menjalankan <code>insertUser()</code> dan <code>deleteUser()</code> dengan prepared statement.</p>
        </div>

        <?php if ($dbError !== ''): ?>
            <div class="alert alert-error" role="alert">
                <strong>Gagal terhubung:</strong> <?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php else: ?>
            <div class="alert alert-success" role="status">
                <strong><?= htmlspecialchars($statusKoneksi, ENT_QUOTES, 'UTF-8'); ?></strong>
                Versi server: <?= htmlspecialchars($serverInfo, ENT_QUOTES, 'UTF-8'); ?> | Total pengguna: <?= count($users); ?> baris.
            </div>

            <?php if ($pesanAksi !== ''): ?>
                <div class="alert alert-<?= $tipeAksi === 'error' ? 'error' : 'success'; ?>" role="status">
                    <?= htmlspecialchars($pesanAksi, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="split-layout">
                <section class="panel">
                    <h2>Uji Insert Prepared Statement</h2>
                    <form method="post" class="oop-form" data-loading-form>
                        <input type="hidden" name="aksi" value="tambah">
                        <div class="form-group">
                            <label class="form-label" for="db_nama">Nama <span class="req-mark">(wajib)</span></label>
                            <input class="form-control" type="text" id="db_nama" name="nama" required placeholder="Contoh: O'Connor atau nama biasa">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="db_email">Email <span class="req-mark">(wajib)</span></label>
                            <input class="form-control" type="email" id="db_email" name="email" required placeholder="uji@kampus.ac.id">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary" data-submit-btn>Simpan ke Tabel Users</button>
                            <span class="form-loading-note" aria-live="polite" hidden>Menyimpan data...</span>
                        </div>
                    </form>
                    <p class="field-help">Alasan keamanan: menggabungkan input pengguna langsung ke string SQL memungkinkan penyerang menyisipkan sintaks SQL berbahaya (SQL injection). Prepared statement memisahkan query dari data input sehingga tanda kutip tetap diperlakukan sebagai teks biasa.</p>
                </section>

                <section class="panel">
                    <h2>Daftar Tabel <code>users</code> (<code>getAllUsers()</code>)</h2>
                    <?php if (empty($users)): ?>
                        <div class="empty-state">
                            <h3>Tabel users masih kosong</h3>
                            <p>Gunakan form di samping untuk menambahkan pengguna pertama.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): ?>
                                        <tr>
                                            <td><?= (int)$u['id']; ?></td>
                                            <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td>
                                                <form method="post" class="inline-form" data-confirm="Hapus pengguna <?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8'); ?>?">
                                                    <input type="hidden" name="aksi" value="hapus">
                                                    <input type="hidden" name="id" value="<?= (int)$u['id']; ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        <?php endif; ?>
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

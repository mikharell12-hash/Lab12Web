<?php
$pageTitle = 'Laboratorium Class Form Dinamis';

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
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Sesi formulir tidak valid.';
    } else {
        $values['nama'] = trim((string)($_POST['nama'] ?? ''));
        $values['email'] = trim((string)($_POST['email'] ?? ''));
        $pass = (string)($_POST['pass'] ?? '');
        $values['tanggal_lahir'] = trim((string)($_POST['tanggal_lahir'] ?? ''));
        $values['jenis_kelamin'] = trim((string)($_POST['jenis_kelamin'] ?? ''));
        $values['agama'] = trim((string)($_POST['agama'] ?? ''));
        $values['hobi'] = isset($_POST['hobi']) && is_array($_POST['hobi']) ? array_values($_POST['hobi']) : [];
        $values['alamat'] = trim((string)($_POST['alamat'] ?? ''));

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
            $errors['tanggal_lahir'] = 'Tanggal lahir wajib diisi.';
        }
        if (!in_array($values['jenis_kelamin'], ['L', 'P'], true)) {
            $errors['jenis_kelamin'] = 'Pilih jenis kelamin.';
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
}

$form = new Form(url('latihan/form'), 'Kirim Uji Form');
$form->setCsrfToken(csrfToken());
$form->addField('nama', 'Nama Lengkap', 'text', [], true, $values['nama'], ['placeholder' => 'Nama lengkap mahasiswa']);
$form->addField('email', 'Email', 'email', [], true, $values['email'], ['placeholder' => 'nama@kampus.ac.id']);
$form->addField('pass', 'Password', 'password', [], true, '', ['placeholder' => 'Minimal 6 karakter']);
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
], false, $values['hobi'], ['help' => 'Boleh memilih lebih dari satu pilihan.']);
$form->addField('alamat', 'Alamat Lengkap', 'textarea', [], true, $values['alamat'], ['rows' => 4]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Laboratorium Class Form (Latihan 2)</h1>
        <p class="page-lead">Menguji seluruh tipe field pada <code>class/Form.php</code> termasuk <code>date</code>, <code>required</code>, nilai default, dan checkbox multi-nilai.</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= e(url('latihan/form_input.php')); ?>" class="btn btn-secondary">Buka Versi Mandiri</a>
    </div>
</div>

<div class="split-layout">
    <section class="panel">
        <h2>Form Input Mahasiswa</h2>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" role="alert">
                <strong>Validasi gagal:</strong> <?= e($errors['form'] ?? 'Periksa kolom yang ditandai.'); ?>
            </div>
        <?php endif; ?>
        <?php $form->displayForm(); ?>
    </section>

    <section class="panel">
        <h2>Output Penerima POST (Escaping HTML)</h2>
        <?php if ($submitted && $hasil !== null): ?>
            <div class="alert alert-success" role="status">
                <strong>Data POST diterima:</strong> Semua nilai telah disaring dengan <code>htmlspecialchars()</code>.
            </div>
            <dl class="result-list">
                <dt>Nama Lengkap</dt>
                <dd><?= e($hasil['nama']); ?></dd>
                <dt>Email</dt>
                <dd><?= e($hasil['email']); ?></dd>
                <dt>Password</dt>
                <dd>Terverifikasi (<?= (int)$hasil['panjang_password']; ?> karakter)</dd>
                <dt>Tanggal Lahir</dt>
                <dd><?= e($hasil['tanggal_lahir']); ?></dd>
                <dt>Jenis Kelamin</dt>
                <dd><?= $hasil['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?></dd>
                <dt>Agama</dt>
                <dd><?= e($hasil['agama']); ?></dd>
                <dt>Hobi</dt>
                <dd><?= !empty($hasil['hobi']) ? e(implode(', ', $hasil['hobi'])) : 'Tidak dipilih'; ?></dd>
                <dt>Alamat</dt>
                <dd><?= nl2br(e($hasil['alamat'])); ?></dd>
            </dl>
        <?php else: ?>
            <div class="empty-state">
                <h3>Menunggu pengiriman form</h3>
                <p>Lengkapi field di samping lalu tekan <strong>Kirim Uji Form</strong> untuk melihat hasil POST yang aman terhadap injeksi HTML.</p>
            </div>
        <?php endif; ?>
    </section>
</div>

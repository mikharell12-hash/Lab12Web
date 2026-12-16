<?php
$pageTitle = 'Tambah Kategori';
$errors = [];
$values = [
    'nama_kategori' => '',
    'slug' => '',
    'deskripsi' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db instanceof Database) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Sesi formulir tidak valid.';
    } else {
        $values['nama_kategori'] = trim((string)($_POST['nama_kategori'] ?? ''));
        $rawSlug = trim((string)($_POST['slug'] ?? ''));
        $values['slug'] = $rawSlug !== '' ? slugify($rawSlug) : slugify($values['nama_kategori']);
        $values['deskripsi'] = trim((string)($_POST['deskripsi'] ?? ''));

        if ($values['nama_kategori'] === '') {
            $errors['nama_kategori'] = 'Nama kategori wajib diisi.';
        }
        if ($values['slug'] === '') {
            $errors['slug'] = 'Slug hanya boleh berisi huruf, angka, dan tanda hubung.';
        }

        if (empty($errors)) {
            try {
                $db->insertKategori($values['nama_kategori'], $values['slug'], $values['deskripsi']);
                setFlash('success', 'Kategori baru berhasil ditambahkan.');
                redirectTo('kategori/index');
            } catch (mysqli_sql_exception $e) {
                error_log($e->getMessage());
                $errors['nama_kategori'] = 'Nama kategori atau slug sudah digunakan.';
            }
        }
    }
}

$form = new Form(url('kategori/tambah'), 'Simpan Kategori');
$form->setCsrfToken(csrfToken());
$form->setCancelUrl(url('kategori/index'), 'Kembali');
$form->addField('nama_kategori', 'Nama Kategori', 'text', [], true, $values['nama_kategori'], [
    'placeholder' => 'Contoh: Keamanan Aplikasi',
]);
$form->addField('slug', 'Slug URL', 'text', [], false, $values['slug'], [
    'placeholder' => 'Kosongkan agar dibuat otomatis dari nama',
]);
$form->addField('deskripsi', 'Deskripsi Singkat', 'textarea', [], false, $values['deskripsi'], [
    'rows' => 3,
]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Tambah Kategori</h1>
        <p class="page-lead">Tambahkan kategori baru untuk mengelompokkan artikel pada modul konten.</p>
    </div>
</div>

<section class="panel panel-narrow">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Gagal menyimpan kategori:</strong> <?= e($errors['form'] ?? 'Periksa kolom yang ditandai.'); ?>
        </div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

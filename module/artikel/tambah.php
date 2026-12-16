<?php
$pageTitle = 'Tambah Artikel';
$errors = [];
$values = [
    'judul' => '',
    'kategori_id' => '',
    'status' => 'Terbit',
    'tag' => '',
    'isi' => '',
];
$kategoriOptions = ($db instanceof Database) ? $db->getKategoriOptions() : ['' => 'Pilih kategori'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db instanceof Database) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.';
    } else {
        $values['judul'] = trim((string)($_POST['judul'] ?? ''));
        $values['kategori_id'] = trim((string)($_POST['kategori_id'] ?? ''));
        $values['status'] = trim((string)($_POST['status'] ?? 'Terbit'));
        $values['tag'] = trim((string)($_POST['tag'] ?? ''));
        $values['isi'] = trim((string)($_POST['isi'] ?? ''));

        if ($values['judul'] === '') {
            $errors['judul'] = 'Judul artikel wajib diisi.';
        }
        $katId = (int)$values['kategori_id'];
        if ($katId <= 0 || !array_key_exists((string)$katId, $kategoriOptions)) {
            $errors['kategori_id'] = 'Pilih kategori artikel yang tersedia.';
        }
        if (!in_array($values['status'], ['Terbit', 'Draf'], true)) {
            $errors['status'] = 'Status artikel harus Terbit atau Draf.';
        }
        if ($values['isi'] === '') {
            $errors['isi'] = 'Isi artikel wajib diisi.';
        }

        if (empty($errors)) {
            try {
                $db->insertArtikel(
                    $values['judul'],
                    $katId,
                    $values['status'],
                    $values['tag'],
                    $values['isi']
                );
                setFlash('success', 'Artikel baru berhasil disimpan.');
                redirectTo('artikel/index');
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $errors['form'] = 'Terjadi kesalahan saat menyimpan artikel ke database.';
            }
        }
    }
}

$form = new Form(url('artikel/tambah'), 'Simpan Artikel');
$form->setCsrfToken(csrfToken());
$form->setCancelUrl(url('artikel/index'), 'Kembali');
$form->addField('judul', 'Judul Artikel', 'text', [], true, $values['judul'], [
    'placeholder' => "Contoh: Panduan Prepared Statement & Tanda Kutip (')",
]);
$form->addField('kategori_id', 'Kategori', 'select', $kategoriOptions, true, $values['kategori_id']);
$form->addField('status', 'Status Publikasi', 'radio', [
    'Terbit' => 'Terbit',
    'Draf' => 'Draf',
], true, $values['status']);
$form->addField('tag', 'Tag', 'text', [], false, $values['tag'], [
    'placeholder' => 'Pisahkan dengan koma, contoh: php, oop, mysqli',
]);
$form->addField('isi', 'Isi Artikel', 'textarea', [], true, $values['isi'], [
    'rows' => 6,
    'placeholder' => 'Tulis isi artikel di sini. Mendukung tanda kutip tunggal dan karakter khusus dengan aman.',
]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Tambah Artikel</h1>
        <p class="page-lead">Form dibangun menggunakan class <code>Form</code>. Jika validasi gagal, nilai input yang sudah ditulis tetap dipertahankan.</p>
    </div>
</div>

<section class="panel panel-narrow">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Penyimpanan dibatalkan:</strong> <?= e($errors['form'] ?? 'Periksa field wajib yang ditandai di bawah.'); ?>
        </div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

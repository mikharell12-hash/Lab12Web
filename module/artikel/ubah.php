<?php
$pageTitle = 'Ubah Artikel';
$id = (int)($routeParam ?? ($_GET['id'] ?? 0));
$artikel = ($db instanceof Database && $id > 0) ? $db->getArtikelById($id) : null;

if ($artikel === null) {
    setFlash('error', 'Artikel dengan ID tersebut tidak ditemukan.');
    redirectTo('artikel/index');
}

$errors = [];
$values = [
    'judul' => $artikel['judul'],
    'kategori_id' => (string)$artikel['kategori_id'],
    'status' => $artikel['status'],
    'tag' => (string)$artikel['tag'],
    'isi' => $artikel['isi'],
];
$kategoriOptions = $db->getKategoriOptions();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                $db->updateArtikel(
                    $id,
                    $values['judul'],
                    $katId,
                    $values['status'],
                    $values['tag'],
                    $values['isi']
                );
                setFlash('success', 'Perubahan artikel berhasil disimpan.');
                redirectTo('artikel/index');
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $errors['form'] = 'Gagal memperbarui artikel di database.';
            }
        }
    }
}

$form = new Form(url('artikel/ubah/' . $id), 'Simpan Perubahan');
$form->setCsrfToken(csrfToken());
$form->setCancelUrl(url('artikel/index'), 'Kembali');
$form->addField('judul', 'Judul Artikel', 'text', [], true, $values['judul']);
$form->addField('kategori_id', 'Kategori', 'select', $kategoriOptions, true, $values['kategori_id']);
$form->addField('status', 'Status Publikasi', 'radio', [
    'Terbit' => 'Terbit',
    'Draf' => 'Draf',
], true, $values['status']);
$form->addField('tag', 'Tag', 'text', [], false, $values['tag']);
$form->addField('isi', 'Isi Artikel', 'textarea', [], true, $values['isi'], ['rows' => 6]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Ubah Artikel #<?= (int)$id; ?></h1>
        <p class="page-lead">Nilai lama dimuat melalui parameter default pada class <code>Form</code> dan diperbarui via prepared statement.</p>
    </div>
</div>

<section class="panel panel-narrow">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Pembaruan dibatalkan:</strong> <?= e($errors['form'] ?? 'Periksa field yang ditandai di bawah.'); ?>
        </div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

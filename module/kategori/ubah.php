<?php
$pageTitle = 'Ubah Kategori';
$id = (int)($routeParam ?? ($_GET['id'] ?? 0));
$kategori = ($db instanceof Database && $id > 0) ? $db->getKategoriById($id) : null;

if ($kategori === null) {
    setFlash('error', 'Kategori tidak ditemukan.');
    redirectTo('kategori/index');
}

$errors = [];
$values = [
    'nama_kategori' => $kategori['nama_kategori'],
    'slug' => $kategori['slug'],
    'deskripsi' => (string)$kategori['deskripsi'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            $errors['slug'] = 'Slug tidak valid.';
        }

        if (empty($errors)) {
            try {
                $db->updateKategori($id, $values['nama_kategori'], $values['slug'], $values['deskripsi']);
                setFlash('success', 'Kategori berhasil diperbarui.');
                redirectTo('kategori/index');
            } catch (mysqli_sql_exception $e) {
                error_log($e->getMessage());
                $errors['nama_kategori'] = 'Nama kategori atau slug bentrok dengan data lain.';
            }
        }
    }
}

$form = new Form(url('kategori/ubah/' . $id), 'Simpan Perubahan');
$form->setCsrfToken(csrfToken());
$form->setCancelUrl(url('kategori/index'), 'Kembali');
$form->addField('nama_kategori', 'Nama Kategori', 'text', [], true, $values['nama_kategori']);
$form->addField('slug', 'Slug URL', 'text', [], false, $values['slug']);
$form->addField('deskripsi', 'Deskripsi Singkat', 'textarea', [], false, $values['deskripsi'], ['rows' => 3]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Ubah Kategori #<?= (int)$id; ?></h1>
        <p class="page-lead">Perbarui nama, slug, atau deskripsi kategori melalui prepared statement.</p>
    </div>
</div>

<section class="panel panel-narrow">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Gagal memperbarui:</strong> <?= e($errors['form'] ?? 'Periksa kolom yang ditandai.'); ?>
        </div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

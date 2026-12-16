<?php
$pageTitle = 'Ubah Data Barang';
$id = (int)($routeParam ?? ($_GET['id'] ?? 0));
$barang = ($db instanceof Database && $id > 0) ? $db->getBarangById($id) : null;

if ($barang === null) {
    setFlash('error', 'Data barang tidak ditemukan.');
    redirectTo('barang/index');
}

$errors = [];
$kategoriOptions = [
    'Elektronik' => 'Elektronik',
    'Komputer' => 'Komputer',
    'Aksesoris' => 'Aksesoris',
];
$values = [
    'nama' => $barang['nama'],
    'kategori' => $barang['kategori'],
    'harga_beli' => (string)(int)$barang['harga_beli'],
    'harga_jual' => (string)(int)$barang['harga_jual'],
    'stok' => (string)(int)$barang['stok'],
    'deskripsi' => (string)$barang['deskripsi'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Sesi formulir tidak valid.';
    } else {
        $values['nama'] = trim((string)($_POST['nama'] ?? ''));
        $values['kategori'] = trim((string)($_POST['kategori'] ?? ''));
        $values['harga_beli'] = trim((string)($_POST['harga_beli'] ?? ''));
        $values['harga_jual'] = trim((string)($_POST['harga_jual'] ?? ''));
        $values['stok'] = trim((string)($_POST['stok'] ?? ''));
        $values['deskripsi'] = trim((string)($_POST['deskripsi'] ?? ''));

        if ($values['nama'] === '') {
            $errors['nama'] = 'Nama barang wajib diisi.';
        }
        if (!isset($kategoriOptions[$values['kategori']])) {
            $errors['kategori'] = 'Pilih kategori yang valid.';
        }
        if (!ctype_digit($values['harga_beli']) || (int)$values['harga_beli'] <= 0) {
            $errors['harga_beli'] = 'Harga beli harus lebih dari 0.';
        }
        if (!ctype_digit($values['harga_jual']) || (int)$values['harga_jual'] <= 0) {
            $errors['harga_jual'] = 'Harga jual harus lebih dari 0.';
        }
        if (!ctype_digit($values['stok'])) {
            $errors['stok'] = 'Stok harus 0 atau lebih.';
        }

        if (empty($errors)) {
            try {
                $db->updateBarang(
                    $id,
                    $values['kategori'],
                    $values['nama'],
                    $values['deskripsi'],
                    (int)$values['harga_beli'],
                    (int)$values['harga_jual'],
                    (int)$values['stok']
                );
                setFlash('success', 'Perubahan data barang berhasil disimpan.');
                redirectTo('barang/index');
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $errors['form'] = 'Gagal memperbarui data barang.';
            }
        }
    }
}

$form = new Form(url('barang/ubah/' . $id), 'Simpan Perubahan');
$form->setCsrfToken(csrfToken());
$form->setCancelUrl(url('barang/index'), 'Kembali');
$form->addField('nama', 'Nama Barang', 'text', [], true, $values['nama']);
$form->addField('kategori', 'Kategori', 'select', $kategoriOptions, true, $values['kategori']);
$form->addField('harga_beli', 'Harga Beli (Rp)', 'number', [], true, $values['harga_beli'], ['min' => '1']);
$form->addField('harga_jual', 'Harga Jual (Rp)', 'number', [], true, $values['harga_jual'], ['min' => '1']);
$form->addField('stok', 'Jumlah Stok', 'number', [], true, $values['stok'], ['min' => '0']);
$form->addField('deskripsi', 'Deskripsi Singkat', 'textarea', [], false, $values['deskripsi'], ['rows' => 3]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Ubah Data Barang #<?= (int)$id; ?></h1>
        <p class="page-lead">Perbarui informasi inventaris menggunakan class <code>Form</code> dan prepared statement <code>Database::updateBarang()</code>.</p>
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

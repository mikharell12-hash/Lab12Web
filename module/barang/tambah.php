<?php
$pageTitle = 'Tambah Data Barang';
$errors = [];
$kategoriOptions = [
    '' => 'Pilih kategori barang',
    'Elektronik' => 'Elektronik',
    'Komputer' => 'Komputer',
    'Aksesoris' => 'Aksesoris',
];
$values = [
    'nama' => '',
    'kategori' => '',
    'harga_beli' => '',
    'harga_jual' => '',
    'stok' => '1',
    'deskripsi' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db instanceof Database) {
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
        if ($values['kategori'] === '' || !isset($kategoriOptions[$values['kategori']])) {
            $errors['kategori'] = 'Pilih kategori yang tersedia.';
        }
        if (!ctype_digit($values['harga_beli']) || (int)$values['harga_beli'] <= 0) {
            $errors['harga_beli'] = 'Harga beli harus berupa bilangan bulat lebih dari 0.';
        }
        if (!ctype_digit($values['harga_jual']) || (int)$values['harga_jual'] <= 0) {
            $errors['harga_jual'] = 'Harga jual harus berupa bilangan bulat lebih dari 0.';
        }
        if (!ctype_digit($values['stok'])) {
            $errors['stok'] = 'Stok harus berupa bilangan bulat 0 atau lebih.';
        }

        if (empty($errors)) {
            try {
                $db->insertBarang(
                    $values['kategori'],
                    $values['nama'],
                    $values['deskripsi'],
                    (int)$values['harga_beli'],
                    (int)$values['harga_jual'],
                    (int)$values['stok']
                );
                setFlash('success', 'Data barang baru berhasil disimpan.');
                redirectTo('barang/index');
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $errors['form'] = 'Gagal menyimpan data barang ke database.';
            }
        }
    }
}

$form = new Form(url('barang/tambah'), 'Simpan Barang');
$form->setCsrfToken(csrfToken());
$form->setCancelUrl(url('barang/index'), 'Kembali');
$form->addField('nama', 'Nama Barang', 'text', [], true, $values['nama'], ['placeholder' => 'Contoh: Monitor IPS 24 Inci']);
$form->addField('kategori', 'Kategori', 'select', $kategoriOptions, true, $values['kategori']);
$form->addField('harga_beli', 'Harga Beli (Rp)', 'number', [], true, $values['harga_beli'], ['min' => '1', 'placeholder' => '1500000']);
$form->addField('harga_jual', 'Harga Jual (Rp)', 'number', [], true, $values['harga_jual'], ['min' => '1', 'placeholder' => '1850000']);
$form->addField('stok', 'Jumlah Stok', 'number', [], true, $values['stok'], ['min' => '0']);
$form->addField('deskripsi', 'Deskripsi Singkat', 'textarea', [], false, $values['deskripsi'], ['rows' => 3]);
$form->setErrors($errors);
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Tambah Data Barang</h1>
        <p class="page-lead">Membangun formulir inventaris melalui class <code>Form</code> dengan validasi sisi server.</p>
    </div>
</div>

<section class="panel panel-narrow">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Gagal menyimpan:</strong> <?= e($errors['form'] ?? 'Periksa kolom yang ditandai.'); ?>
        </div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

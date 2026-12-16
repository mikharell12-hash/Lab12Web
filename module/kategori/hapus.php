<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Permintaan hapus kategori tidak valid.');
    redirectTo('kategori/index');
}

$id = (int)($_POST['id'] ?? 0);
if ($db instanceof Database && $id > 0) {
    try {
        $db->deleteKategori($id);
        setFlash('success', 'Kategori berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        setFlash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh satu atau lebih artikel.');
    }
}
redirectTo('kategori/index');

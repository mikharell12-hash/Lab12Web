<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Permintaan hapus artikel tidak valid.');
    redirectTo('artikel/index');
}

$id = (int)($_POST['id'] ?? 0);
if ($db instanceof Database && $id > 0) {
    try {
        $db->deleteArtikel($id);
        setFlash('success', 'Artikel berhasil dihapus.');
    } catch (Throwable $e) {
        error_log($e->getMessage());
        setFlash('error', 'Gagal menghapus artikel dari database.');
    }
}
redirectTo('artikel/index');

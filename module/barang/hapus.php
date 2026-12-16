<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Permintaan hapus barang tidak valid.');
    redirectTo('barang/index');
}

$id = (int)($_POST['id_barang'] ?? 0);
if ($db instanceof Database && $id > 0) {
    try {
        $db->deleteBarang($id);
        setFlash('success', 'Data barang berhasil dihapus.');
    } catch (Throwable $e) {
        error_log($e->getMessage());
        setFlash('error', 'Gagal menghapus data barang.');
    }
}
redirectTo('barang/index');

<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Permintaan hapus pengguna tidak valid.');
    redirectTo('user/index');
}

$id = (int)($_POST['id'] ?? 0);
if ($db instanceof Database && $id > 0) {
    try {
        $db->deleteUser($id);
        setFlash('success', 'Pengguna berhasil dihapus.');
    } catch (Throwable $e) {
        error_log($e->getMessage());
        setFlash('error', 'Gagal menghapus pengguna.');
    }
}
redirectTo('user/index');

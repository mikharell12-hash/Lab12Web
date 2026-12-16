<?php
Auth::requireRole('admin');

$pageTitle = 'Kelola Pengguna & Role (Admin)';
$currentUser = Auth::user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db instanceof Database) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Token formulir tidak valid.');
        redirectTo('admin/kelola');
    }

    $action = (string)($_POST['action'] ?? '');
    if ($action === 'ubah_role') {
        $targetId = (int)($_POST['user_id'] ?? 0);
        $newRole = (string)($_POST['role'] ?? '');

        if ($targetId === (int)$currentUser['id'] && $newRole !== 'admin') {
            setFlash('error', 'Anda tidak dapat menurunkan role akun admin yang sedang Anda gunakan.');
            redirectTo('admin/kelola');
        }

        if ($targetId > 0 && in_array($newRole, ['admin', 'user'], true)) {
            try {
                $db->updateUserRole($targetId, $newRole);
                setFlash('success', 'Role pengguna #' . $targetId . ' berhasil diperbarui menjadi ' . $newRole . '.');
            } catch (Throwable $e) {
                error_log($e->getMessage());
                setFlash('error', 'Gagal memperbarui role pengguna.');
            }
        } else {
            setFlash('error', 'Parameter perubahan role tidak valid.');
        }
        redirectTo('admin/kelola');
    }
}

$daftarUser = ($db instanceof Database) ? $db->getAllUsers() : [];
?>
<div class="page-head">
    <div class="page-head-copy">
        <h1>Panel Kelola Admin</h1>
        <p class="page-lead">Halaman khusus role <code>admin</code> yang dilindungi di sisi server melalui <code>Auth::requireRole('admin')</code>. Akun dengan role <code>user</code> akan ditolak dengan HTTP 403.</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= e(url('user/tambah')); ?>" class="btn btn-primary">Tambah Pengguna</a>
        <a href="<?= e(url('dashboard/index')); ?>" class="btn btn-secondary">Dashboard</a>
    </div>
</div>

<section class="panel">
    <h2>Daftar Akun dan Pengaturan Role</h2>
    <?php if (empty($daftarUser)): ?>
        <div class="empty-state">
            <h3>Belum ada akun terdaftar</h3>
            <p>Tambahkan pengguna baru melalui tombol Tambah Pengguna.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role Saat Ini</th>
                        <th>Status Password</th>
                        <th>Ubah Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarUser as $usr): ?>
                        <?php $isSelf = (int)$usr['id'] === (int)$currentUser['id']; ?>
                        <tr>
                            <td><?= (int)$usr['id']; ?></td>
                            <td>
                                <strong><?= e($usr['nama']); ?></strong>
                                <?php if ($isSelf): ?>
                                    <span class="field-help">(akun aktif Anda)</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($usr['email']); ?></td>
                            <td>
                                <span class="role-badge role-<?= $usr['role'] === 'admin' ? 'admin' : 'user'; ?>"><?= e($usr['role']); ?></span>
                            </td>
                            <td>Hash aktif (bcrypt)</td>
                            <td>
                                <?php if ($isSelf): ?>
                                    <span class="field-help">Terkunci untuk akun sendiri</span>
                                <?php else: ?>
                                    <form method="post" action="<?= e(url('admin/kelola')); ?>" class="role-form">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
                                        <input type="hidden" name="action" value="ubah_role">
                                        <input type="hidden" name="user_id" value="<?= (int)$usr['id']; ?>">
                                        <label class="skip-link" for="role_<?= (int)$usr['id']; ?>">Pilih role untuk <?= e($usr['nama']); ?></label>
                                        <select class="role-select" id="role_<?= (int)$usr['id']; ?>" name="role">
                                            <option value="user" <?= $usr['role'] === 'user' ? 'selected' : ''; ?>>user</option>
                                            <option value="admin" <?= $usr['role'] === 'admin' ? 'selected' : ''; ?>>admin</option>
                                        </select>
                                        <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

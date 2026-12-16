<?php
$pageTitle = 'Integrasi REST API & Fetch (AJAX)';
$daftarKategori = ($db instanceof Database) ? $db->getAllKategori() : [];
$sessionUser = Auth::user();
$isLoggedIn = Auth::check();
?>
<div
    id="api-demo-root"
    data-endpoint="<?= e(url('api/artikel.php')); ?>"
    data-csrf="<?= e(csrfToken()); ?>"
    data-logged-in="<?= $isLoggedIn ? '1' : '0'; ?>"
>
    <div class="page-head">
        <div class="page-head-copy">
            <h1>Integrasi REST API &amp; Web Dinamis</h1>
            <p class="page-lead">Halaman ini berkomunikasi dengan <code><?= e(url('api/artikel.php')); ?></code> menggunakan Fetch API (<code>GET</code>, <code>POST</code>, <code>PUT</code>, <code>PATCH</code>, <code>DELETE</code>) dalam format JSON tanpa memuat ulang seluruh halaman.</p>
        </div>
        <div class="page-head-actions">
            <a href="<?= e(url('api/artikel.php')); ?>" class="btn btn-secondary">Buka JSON Murni</a>
            <a href="<?= e(url('artikel/index')); ?>" class="btn btn-secondary">CRUD Klasik</a>
        </div>
    </div>

    <div class="split-layout">
        <section class="panel" aria-labelledby="form-api-heading">
            <h2 id="form-api-heading">Tambah Artikel via Fetch (POST)</h2>

            <?php if ($isLoggedIn && $sessionUser !== null): ?>
                <div class="alert alert-success" role="status">
                    Sesi aktif sebagai <strong><?= e($sessionUser['nama']); ?></strong> (role <code><?= e($sessionUser['role']); ?></code>). Operasi <code>POST</code>, <code>PUT</code>, <code>PATCH</code>, dan <code>DELETE</code> disertai header <code>X-CSRF-Token</code>.
                </div>
            <?php else: ?>
                <div class="alert alert-error" role="status">
                    <strong>Mode Tamu:</strong> Pengambilan data <code>GET</code> tetap terbuka. Anda dapat mencoba mengirim form di bawah untuk melihat respons JSON <code>HTTP 401</code> (bukan redirect HTML), atau <a href="<?= e(url('auth/login')); ?>">login terlebih dahulu</a> untuk menyimpan data.
                </div>
            <?php endif; ?>

            <form id="form-artikel" class="oop-form" novalidate>
                <input type="hidden" id="edit-id" value="">

                <div class="form-group">
                    <label class="form-label" for="judul">Judul Artikel <span class="req-mark">(wajib)</span></label>
                    <input
                        class="form-control"
                        type="text"
                        id="judul"
                        name="judul"
                        required
                        placeholder="Contoh: Belajar Fetch API &amp; JSON"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="kategori_id">Kategori</label>
                    <select class="form-control" id="kategori_id" name="kategori_id">
                        <?php foreach ($daftarKategori as $kat): ?>
                            <option value="<?= (int)$kat['id']; ?>"><?= e($kat['nama_kategori']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="status_artikel">Status Publikasi</label>
                    <select class="form-control" id="status_artikel" name="status">
                        <option value="Terbit">Terbit</option>
                        <option value="Draf">Draf</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tag_artikel">Tag</label>
                    <input
                        class="form-control"
                        type="text"
                        id="tag_artikel"
                        name="tag"
                        placeholder="rest, json, fetch"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="isi">Isi Artikel <span class="req-mark">(wajib)</span></label>
                    <textarea
                        class="form-control"
                        id="isi"
                        name="isi"
                        rows="5"
                        required
                        placeholder="Tulis isi artikel yang akan dikirim sebagai JSON..."
                    ></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="btn-submit-api">Simpan Artikel (POST)</button>
                    <button type="button" class="btn btn-secondary" id="btn-cancel-edit" hidden>Batal Ubah</button>
                </div>
            </form>

            <div id="pesan-api" class="api-feedback" aria-live="polite" hidden></div>
        </section>

        <section class="panel" aria-labelledby="list-api-heading">
            <h2 id="list-api-heading">Daftar Artikel dari API (Fetch GET)</h2>

            <div class="toolbar-form api-toolbar">
                <div class="toolbar-field">
                    <label class="form-label" for="api-search">Filter Kata Kunci</label>
                    <input
                        class="form-control"
                        type="search"
                        id="api-search"
                        placeholder="Cari judul, tag, atau isi via GET ?q=..."
                    >
                </div>
                <div class="toolbar-actions">
                    <button type="button" class="btn btn-secondary" id="btn-filter-api">Cari (GET)</button>
                    <button type="button" class="btn btn-secondary" id="btn-reload-api">Muat Ulang</button>
                </div>
            </div>

            <div id="daftar-artikel" class="api-article-list" aria-live="polite">
                Memuat data...
            </div>
        </section>
    </div>

    <section class="panel" aria-labelledby="network-log-heading">
        <div class="api-log-header">
            <div>
                <h2 id="network-log-heading">Log Inspector Request &amp; Response HTTP</h2>
                <p class="field-help">Mencatat setiap permintaan <code>fetch()</code> nyata beserta kode status HTTP, payload JSON, dan respons server.</p>
            </div>
            <div class="toolbar-actions">
                <button type="button" class="btn btn-secondary btn-sm" id="btn-test-405">Uji Method 405 (OPTIONS)</button>
                <button type="button" class="btn btn-secondary btn-sm" id="btn-test-network-err">Uji Gagal Jaringan</button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table network-log-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Method</th>
                        <th>Endpoint</th>
                        <th>Status</th>
                        <th>Request Payload</th>
                        <th>Response JSON</th>
                    </tr>
                </thead>
                <tbody id="api-network-log-body">
                    <tr id="api-log-empty-row">
                        <td colspan="6" class="field-help">Menunggu permintaan Fetch pertama...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<dialog class="confirm-dialog" id="apiDeleteDialog" aria-labelledby="apiDeleteTitle" aria-describedby="apiDeleteDesc">
    <div class="confirm-dialog-body">
        <h2 id="apiDeleteTitle">Konfirmasi Hapus via API (DELETE)</h2>
        <p id="apiDeleteDesc">Artikel ini akan dihapus melalui endpoint REST API.</p>
        <div class="confirm-dialog-actions">
            <button type="button" class="btn btn-secondary" id="apiDeleteCancel">Batal</button>
            <button type="button" class="btn btn-danger" id="apiDeleteConfirm">Ya, Hapus (DELETE)</button>
        </div>
    </div>
</dialog>

<script src="<?= e(asset('assets/js/artikel-api.js')); ?>" defer></script>

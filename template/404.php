<section class="panel error-panel" aria-labelledby="heading-404">
    <p class="error-code">HTTP 404</p>
    <h1 id="heading-404">Modul atau halaman tidak ditemukan</h1>
    <p class="page-lead">
        Rute <code>/<?= e($routeKey); ?></code> tidak terdaftar pada daftar whitelist di <code>index.php</code>.
        Router menolak permintaan di luar whitelist untuk mencegah pemanggilan berkas yang tidak direncanakan.
    </p>
    <div class="form-actions">
        <a href="<?= e(url('artikel/index')); ?>" class="btn btn-primary">Kembali ke Daftar Artikel</a>
        <a href="<?= e(url('barang/index')); ?>" class="btn btn-secondary">Buka Data Barang</a>
    </div>
</section>

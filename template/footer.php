        </main>
    </div>

    <footer class="site-footer">
        <div class="footer-inner">
            <p>Praktikum 10: PHP OOP dan Framework Modular | Alleizandro Lim (312510395, I252A)</p>
            <p class="footer-note">Database aktif: <code>latihan_oop</code> (MySQLi Prepared Statement)</p>
        </div>
    </footer>
</div>

<dialog class="confirm-dialog" id="confirmDialog" aria-labelledby="confirmDialogTitle" aria-describedby="confirmDialogDesc">
    <div class="confirm-dialog-body">
        <h2 id="confirmDialogTitle">Konfirmasi Penghapusan</h2>
        <p id="confirmDialogDesc">Data yang dihapus tidak dapat dikembalikan.</p>
        <div class="confirm-dialog-actions">
            <button type="button" class="btn btn-secondary" id="confirmCancelBtn">Batal</button>
            <button type="button" class="btn btn-danger" id="confirmOkBtn">Ya, Hapus Data</button>
        </div>
    </div>
</dialog>

<script src="<?= e(asset('assets/js/app.js')); ?>" defer></script>
</body>
</html>

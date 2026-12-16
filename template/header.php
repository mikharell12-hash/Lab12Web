<?php
$flash = consumeFlash();
$sessionUser = Auth::user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?> | Lab10Web</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('lab10_theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (err) {}
        })();
    </script>
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')); ?>">
</head>
<body>
<a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

<div class="app-frame" data-app-frame>
    <header class="site-header">
        <div class="header-left">
            <button
                type="button"
                class="btn-shell mobile-menu-btn"
                id="mobileMenuToggle"
                aria-expanded="false"
                aria-controls="sidebarNav"
            >
                Menu
            </button>
            <button
                type="button"
                class="btn-shell desktop-collapse-btn"
                id="sidebarCollapseToggle"
                aria-expanded="true"
                aria-controls="sidebarNav"
            >
                Ringkas Menu
            </button>
            <a href="<?= e(url(Auth::check() ? 'dashboard/index' : 'artikel/index')); ?>" class="brand-wordmark">
                <span class="brand-title">Lab10Web</span>
                <span class="brand-subtitle">PHP OOP &amp; Autentikasi</span>
            </a>
        </div>

        <div class="header-right">
            <span class="route-readout" title="Rute aktif saat ini">
                <code>/<?= e($activeRoute); ?></code>
            </span>
            <?php if ($sessionUser !== null): ?>
                <a href="<?= e(url('profil/index')); ?>" class="btn-shell session-chip" title="Lihat profil sesi aktif">
                    <span><?= e($sessionUser['nama']); ?></span>
                    <span class="role-badge role-<?= $sessionUser['role'] === 'admin' ? 'admin' : 'user'; ?>"><?= e($sessionUser['role']); ?></span>
                </a>
            <?php else: ?>
                <a href="<?= e(url('auth/login')); ?>" class="btn-shell session-chip">Login</a>
            <?php endif; ?>
            <button
                type="button"
                class="btn-shell theme-toggle-btn"
                id="themeToggle"
                aria-pressed="false"
            >
                Mode Gelap
            </button>
        </div>
    </header>

    <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>

    <div class="layout-body">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <main class="main-content" id="konten-utama" tabindex="-1">
            <?php if ($dbFatalError !== ''): ?>
                <div class="alert alert-error" role="alert">
                    <strong>Koneksi database gagal:</strong> <?= e($dbFatalError); ?>
                    Impor berkas <code>database.sql</code> ke MySQL lalu muat ulang halaman.
                </div>
            <?php endif; ?>

            <?php if ($flash !== null): ?>
                <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success'; ?>" role="status">
                    <?= e($flash['message']); ?>
                </div>
            <?php endif; ?>

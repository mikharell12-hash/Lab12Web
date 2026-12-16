<?php
$isLoggedIn = Auth::check();
$authUser = Auth::user();
$isAdmin = Auth::isRole('admin');

$accountItems = [];
if ($isLoggedIn) {
    $accountItems[] = ['route' => 'dashboard/index', 'prefix' => 'dashboard/', 'code' => 'DS', 'label' => 'Dashboard', 'count' => null];
    $accountItems[] = ['route' => 'profil/index', 'prefix' => 'profil/', 'code' => 'PR', 'label' => 'Profil Saya', 'count' => null];
    if ($isAdmin) {
        $accountItems[] = ['route' => 'admin/kelola', 'prefix' => 'admin/', 'code' => 'AD', 'label' => 'Kelola Admin', 'count' => null];
    }
} else {
    $accountItems[] = ['route' => 'auth/login', 'prefix' => '', 'code' => 'IN', 'label' => 'Login', 'count' => null];
    $accountItems[] = ['route' => 'auth/register', 'prefix' => '', 'code' => 'RG', 'label' => 'Registrasi', 'count' => null];
}

$kontenItems = [
    ['route' => 'artikel/index', 'prefix' => 'artikel/', 'code' => 'AR', 'label' => 'Artikel', 'count' => $dbCounts['artikel']],
    ['route' => 'artikel/api-demo', 'prefix' => '', 'code' => 'AP', 'label' => 'REST API & Fetch', 'count' => null],
];
if ($isLoggedIn) {
    $kontenItems[] = ['route' => 'artikel/tambah', 'prefix' => '', 'code' => '+A', 'label' => 'Tambah Artikel', 'count' => null];
}
$kontenItems[] = ['route' => 'kategori/index', 'prefix' => 'kategori/', 'code' => 'KT', 'label' => 'Kategori', 'count' => $dbCounts['kategori']];

$crudItems = [
    ['route' => 'barang/index', 'prefix' => 'barang/', 'code' => 'BR', 'label' => 'Data Barang', 'count' => $dbCounts['barang']],
];
if ($isLoggedIn) {
    $crudItems[] = ['route' => 'user/index', 'prefix' => 'user/', 'code' => 'US', 'label' => 'Data Pengguna', 'count' => $dbCounts['users']];
}

$navGroups = [
    [
        'heading' => 'Akun & Sesi',
        'items' => $accountItems,
        'show_logout' => $isLoggedIn,
    ],
    [
        'heading' => 'Modul Konten',
        'items' => $kontenItems,
        'show_logout' => false,
    ],
    [
        'heading' => 'Integrasi CRUD',
        'items' => $crudItems,
        'show_logout' => false,
    ],
    [
        'heading' => 'Laboratorium OOP',
        'items' => [
            ['route' => 'latihan/oop', 'prefix' => '', 'code' => 'CL', 'label' => 'Class Mobil, Mhs, Produk', 'count' => null],
            ['route' => 'latihan/form', 'prefix' => '', 'code' => 'FM', 'label' => 'Form Dinamis', 'count' => null],
            ['route' => 'latihan/database', 'prefix' => '', 'code' => 'DB', 'label' => 'Uji Database', 'count' => null],
        ],
        'show_logout' => false,
    ],
];

$standaloneLinks = [
    ['href' => url('api/artikel.php'), 'code' => 'JS', 'label' => 'api/artikel.php (JSON)'],
    ['href' => url('latihan/mobil.php'), 'code' => '01', 'label' => 'latihan/mobil.php'],
    ['href' => url('latihan/form_input.php'), 'code' => '02', 'label' => 'latihan/form_input.php'],
    ['href' => url('latihan/uji_database.php'), 'code' => '03', 'label' => 'latihan/uji_database.php'],
    ['href' => url('admin/rahasia'), 'code' => '404', 'label' => 'Uji Rute 404'],
];
?>
<aside class="sidebar" id="sidebarNav" aria-label="Navigasi Modul">
    <div class="sidebar-mobile-head">
        <span class="sidebar-mobile-title">Navigasi Modul</span>
        <button type="button" class="btn-shell" id="mobileMenuClose">Tutup</button>
    </div>

    <nav class="sidebar-nav" aria-label="Daftar Modul Utama">
        <?php foreach ($navGroups as $group): ?>
            <div class="nav-group">
                <p class="nav-group-label"><?= e($group['heading']); ?></p>
                <ul class="nav-list">
                    <?php foreach ($group['items'] as $item): ?>
                        <?php
                        $isExact = $activeRoute === $item['route'];
                        $isGroupMatch = $item['prefix'] !== ''
                            && strpos($activeRoute, $item['prefix']) === 0
                            && $activeRoute !== 'artikel/tambah'
                            && $activeRoute !== 'artikel/api-demo';
                        $isActive = $isExact || $isGroupMatch;
                        ?>
                        <li>
                            <a
                                href="<?= e(url($item['route'])); ?>"
                                class="nav-link<?= $isActive ? ' is-active' : ''; ?>"
                                <?= $isActive ? 'aria-current="page"' : ''; ?>
                                title="<?= e($item['label']); ?>"
                            >
                                <span class="nav-code" aria-hidden="true"><?= e($item['code']); ?></span>
                                <span class="nav-label"><?= e($item['label']); ?></span>
                                <?php if ($item['count'] !== null): ?>
                                    <span class="nav-count"><?= (int)$item['count']; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>

                    <?php if (!empty($group['show_logout'])): ?>
                        <li>
                            <form method="post" action="<?= e(url('auth/logout')); ?>" class="sidebar-logout-form">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
                                <button type="submit" class="nav-link nav-link-btn" title="Keluar dari sesi">
                                    <span class="nav-code" aria-hidden="true">LO</span>
                                    <span class="nav-label">Logout</span>
                                </button>
                            </form>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endforeach; ?>

        <div class="nav-group">
            <p class="nav-group-label">Berkas Pengujian</p>
            <ul class="nav-list">
                <?php foreach ($standaloneLinks as $link): ?>
                    <li>
                        <a href="<?= e($link['href']); ?>" class="nav-link" title="<?= e($link['label']); ?>">
                            <span class="nav-code" aria-hidden="true"><?= e($link['code']); ?></span>
                            <span class="nav-label"><?= e($link['label']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>

    <div class="sidebar-meta">
        <?php if ($authUser !== null): ?>
            <p class="meta-name"><?= e($authUser['nama']); ?></p>
            <p class="meta-detail">Sesi aktif | Role: <?= e($authUser['role']); ?></p>
        <?php else: ?>
            <p class="meta-name">Alleizandro Lim</p>
            <p class="meta-detail">NIM 312510395 | Kelas I252A</p>
        <?php endif; ?>
    </div>
</aside>

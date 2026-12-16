<?php
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';
require_once __DIR__ . '/class/Mobil.php';
require_once __DIR__ . '/class/Mahasiswa.php';
require_once __DIR__ . '/class/Produk.php';

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function basePath(): string
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $scriptDir = rtrim($scriptDir, '/');
    return $scriptDir === '.' ? '' : $scriptDir;
}

function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return basePath() . '/' . $clean;
}

function asset(string $path): string
{
    return url($path);
}

function formatRupiah($angka): string
{
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim((string)$slug, '-');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function consumeFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirectTo(string $routePath): void
{
    header('Location: ' . url($routePath));
    exit;
}

$rawPath = $_SERVER['PATH_INFO'] ?? $_SERVER['ORIG_PATH_INFO'] ?? '';
if ($rawPath === '' && isset($_GET['route']) && is_string($_GET['route'])) {
    $rawPath = '/' . ltrim($_GET['route'], '/');
}
if ($rawPath === '') {
    $rawPath = '/artikel/index';
}

$segments = array_values(array_filter(explode('/', trim($rawPath, '/')), static function ($seg) {
    return $seg !== '';
}));

$module = $segments[0] ?? 'artikel';
$page = $segments[1] ?? 'index';
$routeParam = isset($segments[2]) ? $segments[2] : null;
$routeKey = $module . '/' . $page;

$routes = [
    'artikel/index' => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
    'artikel/hapus' => __DIR__ . '/module/artikel/hapus.php',
    'artikel/api-demo' => __DIR__ . '/module/artikel/api-demo.php',

    'kategori/index' => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah' => __DIR__ . '/module/kategori/ubah.php',
    'kategori/hapus' => __DIR__ . '/module/kategori/hapus.php',

    'barang/index' => __DIR__ . '/module/barang/index.php',
    'barang/tambah' => __DIR__ . '/module/barang/tambah.php',
    'barang/ubah' => __DIR__ . '/module/barang/ubah.php',
    'barang/hapus' => __DIR__ . '/module/barang/hapus.php',

    'user/index' => __DIR__ . '/module/user/index.php',
    'user/tambah' => __DIR__ . '/module/user/tambah.php',
    'user/ubah' => __DIR__ . '/module/user/ubah.php',
    'user/hapus' => __DIR__ . '/module/user/hapus.php',

    'latihan/oop' => __DIR__ . '/module/latihan/oop.php',
    'latihan/form' => __DIR__ . '/module/latihan/form.php',
    'latihan/database' => __DIR__ . '/module/latihan/database.php',

    'auth/register' => __DIR__ . '/module/auth/register.php',
    'auth/login' => __DIR__ . '/module/auth/login.php',
    'auth/logout' => __DIR__ . '/module/auth/logout.php',

    'dashboard/index' => __DIR__ . '/module/dashboard/index.php',
    'profil/index' => __DIR__ . '/module/profil/index.php',
    'admin/kelola' => __DIR__ . '/module/admin/kelola.php',
];

$protectedRoutes = [
    'dashboard/index',
    'profil/index',
    'artikel/tambah',
    'artikel/ubah',
    'artikel/hapus',
    'kategori/tambah',
    'kategori/ubah',
    'kategori/hapus',
    'barang/tambah',
    'barang/ubah',
    'barang/hapus',
    'user/index',
    'user/tambah',
    'user/ubah',
    'user/hapus',
];

$adminRoutes = [
    'admin/kelola',
];

$db = null;
$dbFatalError = '';
$dbCounts = ['artikel' => 0, 'kategori' => 0, 'barang' => 0, 'users' => 0];

try {
    $db = new Database();
    $dbCounts = $db->getCounts();
} catch (Throwable $e) {
    $dbFatalError = $e->getMessage();
}

$pageTitle = 'Aplikasi Modular PHP OOP';
$activeRoute = $routeKey;

// Enforce authentication and role rules on the server before loading protected modules.
if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole('admin');
} elseif (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Buffer module output so POST redirects run cleanly before header HTML is sent.
ob_start();
if (isset($routes[$routeKey]) && is_file($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    $pageTitle = '404: Halaman Tidak Ditemukan';
    $activeRoute = '404';
    require __DIR__ . '/template/404.php';
}
$mainContent = ob_get_clean();

include __DIR__ . '/template/header.php';
echo $mainContent;
include __DIR__ . '/template/footer.php';

if ($db instanceof Database) {
    $db->close();
}

<?php
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');

function sendJson(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$allowedMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $allowedMethods, true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    sendJson(405, [
        'success' => false,
        'message' => 'Method tidak diizinkan',
    ]);
}

$db = null;

try {
    $db = new Database();

    if ($method === 'GET') {
        if (isset($_GET['id']) && $_GET['id'] !== '') {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                sendJson(400, [
                    'success' => false,
                    'message' => 'ID tidak valid',
                ]);
            }

            $item = $db->getArticleByIdForApi($id);
            if ($item === null) {
                sendJson(404, [
                    'success' => false,
                    'message' => 'Artikel tidak ditemukan',
                ]);
            }

            sendJson(200, [
                'success' => true,
                'data' => $item,
            ]);
        }

        $katId = isset($_GET['kategori']) && $_GET['kategori'] !== ''
            ? (int)$_GET['kategori']
            : null;
        $keyword = trim((string)($_GET['q'] ?? ''));

        $articles = $db->getAllArticles($katId, $keyword);
        sendJson(200, [
            'success' => true,
            'data' => $articles,
        ]);
    }

    // Write endpoints require an authenticated session and return pure JSON 401 instead of HTML redirect.
    if (!Auth::check()) {
        sendJson(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu',
        ]);
    }

    $rawBody = file_get_contents('php://input');
    $input = [];
    if ($method !== 'DELETE' || trim((string)$rawBody) !== '') {
        $decoded = json_decode((string)$rawBody, true);
        if (!is_array($decoded)) {
            if ($method !== 'DELETE') {
                sendJson(400, [
                    'success' => false,
                    'message' => 'Body request harus berupa JSON yang valid',
                ]);
            }
        } else {
            $input = $decoded;
        }
    }

    $csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['csrf_token'] ?? null);
    if (
        !is_string($csrfHeader)
        || !isset($_SESSION['csrf_token'])
        || !hash_equals($_SESSION['csrf_token'], $csrfHeader)
    ) {
        sendJson(403, [
            'success' => false,
            'message' => 'Token CSRF tidak valid atau sesi kedaluwarsa',
        ]);
    }

    if ($method === 'POST') {
        $judul = trim((string)($input['judul'] ?? ''));
        $isi = trim((string)($input['isi'] ?? ''));

        if ($judul === '' || $isi === '') {
            sendJson(400, [
                'success' => false,
                'message' => 'Judul dan isi wajib diisi',
            ]);
        }

        $katId = isset($input['kategori_id']) && (int)$input['kategori_id'] > 0
            ? (int)$input['kategori_id']
            : $db->resolveDefaultKategoriId();

        if ($db->getKategoriById($katId) === null) {
            sendJson(400, [
                'success' => false,
                'message' => 'Kategori yang dipilih tidak valid',
            ]);
        }

        $status = isset($input['status']) ? trim((string)$input['status']) : 'Terbit';
        if (!in_array($status, ['Terbit', 'Draf'], true)) {
            sendJson(400, [
                'success' => false,
                'message' => 'Status harus Terbit atau Draf',
            ]);
        }

        $tag = trim((string)($input['tag'] ?? ''));
        $newId = $db->insertArtikel($judul, $katId, $status, $tag, $isi);
        $created = $db->getArticleByIdForApi($newId);

        sendJson(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id' => $newId,
            'data' => $created,
        ]);
    }

    // PUT, PATCH, and DELETE require a valid positive integer ID in query string (?id=...).
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        sendJson(400, [
            'success' => false,
            'message' => 'ID tidak valid',
        ]);
    }

    if ($method === 'DELETE') {
        $affected = $db->deleteArtikelReturningAffected($id);
        if ($affected < 1) {
            sendJson(404, [
                'success' => false,
                'message' => 'Artikel tidak ditemukan',
            ]);
        }

        sendJson(200, [
            'success' => true,
            'message' => 'Artikel berhasil dihapus',
            'id' => $id,
        ]);
    }

    $existing = $db->getArtikelById($id);
    if ($existing === null) {
        sendJson(404, [
            'success' => false,
            'message' => 'Artikel tidak ditemukan',
        ]);
    }

    if ($method === 'PUT') {
        $judul = trim((string)($input['judul'] ?? ''));
        $isi = trim((string)($input['isi'] ?? ''));

        if ($judul === '' || $isi === '') {
            sendJson(400, [
                'success' => false,
                'message' => 'Judul dan isi wajib diisi',
            ]);
        }

        $katId = isset($input['kategori_id']) && (int)$input['kategori_id'] > 0
            ? (int)$input['kategori_id']
            : (int)$existing['kategori_id'];
        if ($db->getKategoriById($katId) === null) {
            sendJson(400, [
                'success' => false,
                'message' => 'Kategori yang dipilih tidak valid',
            ]);
        }

        $status = isset($input['status']) ? trim((string)$input['status']) : (string)$existing['status'];
        if (!in_array($status, ['Terbit', 'Draf'], true)) {
            sendJson(400, [
                'success' => false,
                'message' => 'Status harus Terbit atau Draf',
            ]);
        }

        $tag = array_key_exists('tag', $input)
            ? trim((string)$input['tag'])
            : (string)$existing['tag'];

        $db->updateArtikel($id, $judul, $katId, $status, $tag, $isi);
        sendJson(200, [
            'success' => true,
            'message' => 'Artikel berhasil diperbarui',
            'data' => $db->getArticleByIdForApi($id),
        ]);
    }

    if ($method === 'PATCH') {
        $updates = [];

        if (array_key_exists('judul', $input)) {
            $judul = trim((string)$input['judul']);
            if ($judul === '') {
                sendJson(400, [
                    'success' => false,
                    'message' => 'Judul tidak boleh kosong',
                ]);
            }
            $updates['judul'] = $judul;
        }

        if (array_key_exists('isi', $input)) {
            $isi = trim((string)$input['isi']);
            if ($isi === '') {
                sendJson(400, [
                    'success' => false,
                    'message' => 'Isi artikel tidak boleh kosong',
                ]);
            }
            $updates['isi'] = $isi;
        }

        if (array_key_exists('kategori_id', $input)) {
            $katId = (int)$input['kategori_id'];
            if ($katId < 1 || $db->getKategoriById($katId) === null) {
                sendJson(400, [
                    'success' => false,
                    'message' => 'Kategori yang dipilih tidak valid',
                ]);
            }
            $updates['kategori_id'] = $katId;
        }

        if (array_key_exists('status', $input)) {
            $status = trim((string)$input['status']);
            if (!in_array($status, ['Terbit', 'Draf'], true)) {
                sendJson(400, [
                    'success' => false,
                    'message' => 'Status harus Terbit atau Draf',
                ]);
            }
            $updates['status'] = $status;
        }

        if (array_key_exists('tag', $input)) {
            $updates['tag'] = trim((string)$input['tag']);
        }

        if (empty($updates)) {
            sendJson(400, [
                'success' => false,
                'message' => 'Tidak ada field yang dikirim untuk diperbarui',
            ]);
        }

        $db->updateArtikelPartial($id, $updates);
        sendJson(200, [
            'success' => true,
            'message' => 'Sebagian data artikel berhasil diperbarui',
            'data' => $db->getArticleByIdForApi($id),
        ]);
    }
} catch (Throwable $e) {
    error_log('API artikel error: ' . $e->getMessage());
    sendJson(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server',
    ]);
} finally {
    if ($db instanceof Database) {
        $db->close();
    }
}

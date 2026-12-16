<?php
class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    public static function isRole(string $role): bool
    {
        return self::check() && (($_SESSION['user']['role'] ?? '') === $role);
    }

    public static function login(array $user): void
    {
        // Rotate the session ID after authentication to prevent session fixation.
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'nama' => (string)$user['nama'],
            'email' => (string)$user['email'],
            'role' => (string)$user['role'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            setFlash('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
            redirectTo('auth/login');
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if (($_SESSION['user']['role'] ?? '') !== $role) {
            http_response_code(403);
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            global $db, $dbFatalError, $dbCounts, $routeKey, $pageTitle, $activeRoute;
            $pageTitle = '403: Akses Ditolak';
            $activeRoute = '403';
            $requiredRole = $role;

            include __DIR__ . '/../template/header.php';
            include __DIR__ . '/../template/403.php';
            include __DIR__ . '/../template/footer.php';

            if ($db instanceof Database) {
                $db->close();
            }
            exit;
        }
    }
}

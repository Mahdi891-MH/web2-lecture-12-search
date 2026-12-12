<?php
const INACTIVITY_LIMIT = 120;

function projectPath(): string
{
    $path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    if (basename($path) === 'labs') $path = dirname($path);
    return rtrim($path, '/') . '/';
}

function isHttps(): bool
{
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

function startSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    session_name('WEBDEV2L12');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => projectPath(), 'secure' => isHttps(),
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_start();
    header('Cache-Control: no-store');
}

function signedIn(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['role']);
}

function destroyLogin(): void
{
    $_SESSION = [];
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600, 'path' => $params['path'],
        'domain' => $params['domain'], 'secure' => $params['secure'],
        'httponly' => $params['httponly'], 'samesite' => 'Lax',
    ]);
    session_destroy();
}

function redirectLogin(string $reason = ''): void
{
    header('Location: ' . projectPath() . 'login.php' . ($reason === '' ? '' : '?' . http_build_query([$reason => 1])), true, 303);
    exit;
}

function enforceTimeout(): void
{
    if (signedIn()) {
        if (time() - (int) ($_SESSION['last_activity'] ?? 0) >= INACTIVITY_LIMIT) {
            destroyLogin();
            redirectLogin('expired');
        }
        $_SESSION['last_activity'] = time();
    }
}

function requireLogin(): void
{
    if (!signedIn()) redirectLogin();
}

function requireAdmin(): void
{
    requireLogin();
    if ($_SESSION['role'] !== 'admin') failPage(403, 'Administrator access is required.');
}

function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION = [
        'user_id' => (int) $user['id'], 'user_name' => $user['name'],
        'role' => $user['role'], 'last_activity' => time(),
    ];
}

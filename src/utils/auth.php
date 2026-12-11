<?php
declare(strict_types=1);

require_once __DIR__ . '/response.php';

/**
 * Memulai session PHP dengan parameter cookie yang aman.
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Memeriksa apakah admin sudah login.
 */
function isAdminLoggedIn(): bool
{
    startSecureSession();
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

/**
 * Mewajibkan autentikasi admin untuk halaman maupun endpoint API.
 */
function requireAdminAuth(bool $isApi = false): void
{
    if (isAdminLoggedIn()) {
        return;
    }

    if ($isApi) {
        jsonResponse([
            'success' => false,
            'message' => 'Sesi Anda telah berakhir. Silakan login kembali.',
        ], 401);
    }

    header('Location: login.php');
    exit;
}

/**
 * Mengambil atau membuat CSRF token pada session aktif.
 */
function getCsrfToken(): string
{
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

/**
 * Memvalidasi CSRF token secara constant-time.
 */
function verifyCsrfToken(?string $token): bool
{
    startSecureSession();
    if (empty($_SESSION['csrf_token']) || $token === null || $token === '') {
        return false;
    }
    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

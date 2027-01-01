<?php
ini_set('display_errors', '0');
set_exception_handler(function (Throwable $error) {
    error_log('FoundIt: ' . get_class($error) . ' in ' . basename($error->getFile()) . ':' . $error->getLine());
    http_response_code(500);
    exit('Unable to complete your request. Please try again later.');
});
require_once __DIR__ . '/db.php';

session_name('foundit');
if (!session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Lax',
    'cookie_path' => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/',
])) {
    throw new RuntimeException('Session unavailable');
}
$userId = $_SESSION['user_id'] ?? null;
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($isPost && !hash_equals($_SESSION['token'], field('token'))) {
    http_response_code(403);
    exit('Invalid or expired form. Reload the page and try again.');
}

function field(string $key): string
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf(): string
{
    return '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
}

function redirect(string $page): void
{
    header("Location: $page", true, 303);
    exit;
}

function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        $_SESSION['next'] = basename($_SERVER['SCRIPT_NAME']);
        redirect('login.php');
    }
}

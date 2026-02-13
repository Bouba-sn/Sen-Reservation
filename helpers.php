<?php
/**
 * Fonctions helper globales
 */

function baseUrl(string $path = ''): string
{
    $config = require __DIR__ . '/config/app.php';
    $base = $config['url'] ?? '';
    if (empty($base)) {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
            . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
            . ($scriptDir === '/' || $scriptDir === '\\' ? '' : $scriptDir);
    }
    $url = rtrim($base, '/');
    return $path ? $url . '/' . ltrim(str_replace(' ', '%20', $path), '/') : $url;
}

function asset(string $path): string
{
    return baseUrl('assets/' . ltrim($path, '/'));
}

function uploadsUrl(string $path = ''): string
{
    return baseUrl('uploads/' . ltrim($path, '/'));
}

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) return null;
    static $user = null;
    if ($user === null && isset($_SESSION['user_id'])) {
        $config = require __DIR__ . '/config/database.php';
        $pdo = new PDO(
            sprintf('mysql:host=%s;dbname=%s;charset=%s', $config['host'], $config['dbname'], $config['charset']),
            $config['username'],
            $config['password']
        );
        $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}

function isAuth(): bool
{
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return ($_SESSION['user_role'] ?? '') === 'admin';
}

function isProvider(): bool
{
    return in_array($_SESSION['user_role'] ?? '', ['admin', 'prestataire']);
}

function e(string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

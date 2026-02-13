<?php
/**
 * Middleware - Vérification des autorisations
 */

namespace Core;

class Middleware
{
    public static function guest(): void
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . baseUrl('/dashboard'));
            exit;
        }
    }

    public static function auth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header('Location: ' . baseUrl('/auth/login'));
            exit;
        }
    }

    public static function role(string|array $allowedRoles): void
    {
        self::auth();
        $userRole = $_SESSION['user_role'] ?? 'client';
        
        $roles = is_array($allowedRoles) ? $allowedRoles : [$allowedRoles];
        
        if (!in_array($userRole, $roles)) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }

    public static function admin(): void
    {
        self::role('admin');
    }

    public static function provider(): void
    {
        self::role(['admin', 'prestataire']);
    }

    public static function client(): void
    {
        self::role(['admin', 'client']);
    }

}

<?php
/**
 * Contrôleur de base - Méthodes communes
 */

namespace Core;

abstract class Controller
{
    protected array $config;
    protected \PDO $db;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../config/app.php';
        $dbConfig = require __DIR__ . '/../config/database.php';
        $this->db = Database::getInstance(array_merge($dbConfig, ['debug' => $this->config['debug'] ?? false]));
    }

    protected function render(string $view, array $data = []): void
    {
        $data['csrf_token'] = $data['csrf_token'] ?? $this->generateCsrfToken();
        extract($data);
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        
        ob_start();
        $viewPath = __DIR__ . "/../views/{$view}.php";
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            die("Vue non trouvée : {$view}");
        }
        $content = ob_get_clean();
        
        require __DIR__ . '/../views/layouts/main.php';
    }

    protected function redirect(string $url, int $code = 302): void
    {
        header("Location: {$url}", true, $code);
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function generateCsrfToken(): string
    {
        if (empty($_SESSION[$this->config['csrf_token']])) {
            $_SESSION[$this->config['csrf_token']] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$this->config['csrf_token']];
    }

    protected function validateCsrf(?string $token): bool
    {
        return $token && hash_equals($_SESSION[$this->config['csrf_token']] ?? '', $token);
    }

    protected function escape(string $str): string
    {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }

    protected function jsonResponse(array $data, int $code = 200): void
    {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($code);
        echo json_encode($data);
        exit;
    }
}

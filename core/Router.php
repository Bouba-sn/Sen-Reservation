<?php
/**
 * Routeur simple - Gère le routage MVC
 */

namespace Core;

class Router
{
    private array $routes = [];
    private ?string $controller = null;
    private ?string $action = null;
    private array $params = [];

    public function __construct()
    {
        $this->parseRequest();
    }

    private function parseRequest(): void
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Retirer le chemin de base (ex: /Sen reservation/public)
        $basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($basePath !== '/' && !empty($basePath) && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = trim($uri, '/');
        $uri = $uri ?: 'home';
        $parts = explode('/', $uri);

        $this->controller = $this->toPascalCase($parts[0] ?? 'home') . 'Controller';
        $this->action = $this->toCamelCase($parts[1] ?? 'index');
        $this->params = array_slice($parts, 2);
    }

    private function toPascalCase(string $str): string
    {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $str)));
    }

    private function toCamelCase(string $str): string
    {
        $pascal = $this->toPascalCase($str);
        return lcfirst($pascal);
    }

    public function dispatch(): void
    {
        $controllerClass = "Controllers\\{$this->controller}";
        
        if (!class_exists($controllerClass)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerClass();
        
        if (!method_exists($controller, $this->action)) {
            $this->notFound();
            return;
        }

        call_user_func_array([$controller, $this->action], $this->params);
    }

    private function notFound(): void
    {
        http_response_code(404);
        require __DIR__ . '/../views/errors/404.php';
    }
}

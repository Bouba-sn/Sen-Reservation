<?php
/**
 * Bootstrap - Chargement de l'application
 */

// Autoloader PSR-4 simplifié
spl_autoload_register(function (string $class): void {
    $prefixes = [
        'Core\\'      => __DIR__ . '/core/',
        'Models\\'    => __DIR__ . '/models/',
        'Controllers\\' => __DIR__ . '/controllers/',
    ];
    
    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

// Session
$config = require __DIR__ . '/config/app.php';
if (session_status() === PHP_SESSION_NONE) {
    session_name($config['session_name']);
    session_start();
}

// Fuseau horaire
date_default_timezone_set($config['timezone'] ?? 'UTC');

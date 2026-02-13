<?php
/**
 * Point d'entrée principal
 */

require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../helpers.php';

use Core\Router;

$router = new Router();
$router->dispatch();

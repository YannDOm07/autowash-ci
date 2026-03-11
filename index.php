<?php
// ===========================
// Front Controller - AutoWash CI
// ===========================

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// Autoloader PSR-4 simplifié
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/app/core/' . $class . '.php',
        __DIR__ . '/app/models/' . $class . '.php',
        __DIR__ . '/app/controllers/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Démarrage du routeur
$router = new Router();
$router->dispatch();

<?php

require __DIR__ . '/../vendor/autoload.php';

use Buki\Router\Router;

$router = new Router([
    'paths' => ['controllers' => __DIR__ . '/../src/Controllers'],
    'namespaces' => ['controllers' => 'App\Controllers'],
]);

$router->get('/', [\App\Controllers\AccueilController::class, 'index']);

$router->run();


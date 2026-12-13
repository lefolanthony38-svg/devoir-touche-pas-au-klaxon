<?php

require __DIR__ . '/../vendor/autoload.php';

use Buki\Router\Router;

$router = new Router([
    'paths' => ['controllers' => __DIR__ . '/../src/Controllers'],
    'namespaces' => ['controllers' => 'App\Controllers'],
    'debug' => true,
]);

session_start();
$router->get('/', [\App\Controllers\AccueilController::class, 'index']);
$router->get('/connexion', [\App\Controllers\ConnexionController::class, 'showLoginForm']);
$router->post('/connexion', [\App\Controllers\ConnexionController::class, 'login']);
$router->get('/deconnexion', [\App\Controllers\ConnexionController::class, 'logout']);
$router->get('/trajet/creer', [\App\Controllers\TrajetController::class, 'create']);
$router->post('/trajet/creer', [\App\Controllers\TrajetController::class, 'store']);
$router->post('/trajet/supprimer/:id', [\App\Controllers\TrajetController::class, 'delete']);
$router->get('/trajet/modifier/:id', [\App\Controllers\TrajetController::class, 'edit']);
$router->post('/trajet/modifier/:id', [\App\Controllers\TrajetController::class, 'update']);

$router->run();


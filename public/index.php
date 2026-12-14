<?php

require __DIR__ . '/../vendor/autoload.php';

use Buki\Router\Router;

$router = new Router([
    'paths' => ['controllers' => __DIR__ . '/../src/Controllers'],
    'namespaces' => ['controllers' => 'App\Controllers'],
    'debug' => false,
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
$router->get('/admin', [\App\Controllers\AdminController::class, 'index']);
$router->get('/admin/utilisateurs', [\App\Controllers\AdminController::class, 'utilisateurs']);
$router->get('/admin/agences', [\App\Controllers\AdminController::class, 'agences']);
$router->post('/admin/agences', [\App\Controllers\AdminController::class, 'storeAgence']);
$router->post('/admin/agences/supprimer/:id', [\App\Controllers\AdminController::class, 'deleteAgence']);
$router->post('/admin/agences/modifier/:id', [\App\Controllers\AdminController::class, 'updateAgence']);
$router->get('/admin/trajets', [\App\Controllers\AdminController::class, 'trajets']);
$router->post('/admin/trajets/supprimer/:id', [\App\Controllers\AdminController::class, 'deleteTrajet']);
$router->run();


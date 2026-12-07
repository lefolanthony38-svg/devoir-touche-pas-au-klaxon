<?php 
require __DIR__ . '/../vendor/autoload.php';

use Buki\Router\Router;

$router = new Router();

$router->get('/', function () {
    try {
        $pdo = \App\Models\Database::getConnection();
        $nb = $pdo->query('SELECT COUNT(*) FROM trajet')->fetchColumn();
        return 'Trajets en base : ' . $nb;
    } catch (\PDOException $e) {
        error_log('Erreur de base de données : ' . $e->getMessage());
        return 'service indisponible, veuillez réessayer plus tard.';
    }
});

$router->run();
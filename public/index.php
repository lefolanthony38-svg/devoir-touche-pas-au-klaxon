<?php 
require __DIR__ . '/../vendor/autoload.php';

use Buki\Router\Router;

$router = new Router();

$router->get('/', function() {
    return 'Hello World!';
});

$router->run();
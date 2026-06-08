<?php
require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

$app = AppFactory::create();

// Middleware para CORS
$app->add(function ($request, $handler) {
    $response = $handler->handle($request);
    return $response
        ->withHeader('Access-Control-Allow-Origin', '*')
        ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization')
        ->withHeader('Content-Type', 'application/json');
});

// Incluir rutas
require __DIR__ . '/../app/Routes/authRoutes.php';
require __DIR__ . '/../app/Routes/conductorRoutes.php';
require __DIR__ . '/../app/Routes/vehiculoRoutes.php';
require __DIR__ . '/../app/Routes/rutaRoutes.php';
require __DIR__ . '/../app/Routes/viajeRoutes.php';

$app->run();
<?php

use App\Controllers\ConductorController;

$app->get('/conductores', function ($request, $response) {
    $controller = new ConductorController();
    return $controller->listar($request, $response);
});

$app->post('/conductores', function ($request, $response) {
    $controller = new ConductorController();
    return $controller->crear($request, $response);
});

$app->put('/conductores/{id}', function ($request, $response, $args) {
    $controller = new ConductorController();
    return $controller->actualizar($request, $response, $args);
});

$app->delete('/conductores/{id}', function ($request, $response, $args) {
    $controller = new ConductorController();
    return $controller->eliminar($request, $response, $args);
});
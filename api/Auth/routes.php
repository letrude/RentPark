<?php
use Slim\App;
use App\AuthController;

return function (App $app) {
    $app->get('/ping', function ($request, $response) {
        $response->getBody()->write("Auth service OK");
        return $response;
    });
    $app->post('/login', [AuthController::class, 'login']);
    $app->post('/register', [AuthController::class, 'inscription']);
};
<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Security\AuthMiddleware;
use App\Security\RoleMiddleware;
use App\PlanningController;

return function (App $app) {
    $app->get('/ping', function ($request, $response) {
        $response->getBody()->write("Pong ! Slim est bien réveillé.");
        return $response;
    });

    $app->group('/api', function (RouteCollectorProxy $group) {

        $group->get('/planning-mensuel', [PlanningController::class, 'getPlanningMensuel'])
            ->add(new RoleMiddleware(['admin','employe']));

    })->add(new AuthMiddleware());
};
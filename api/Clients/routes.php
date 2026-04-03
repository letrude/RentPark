<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Security\AuthMiddleware;
use App\Security\RoleMiddleware;
use App\ClientController;

return function (App $app) {
    $app->get('/ping', function ($request, $response) {
        $response->getBody()->write("Pong ! Slim est bien réveillé.");
        return $response;
    });

    $app->group('/api', function (RouteCollectorProxy $group) {

        // GET liste — tous les connectés
        $group->get('/clients', [ClientController::class, 'list']);

        // Tout le reste — admin et employe seulement
        $group->get('/clients/{IdClient}', [ClientController::class, 'getOne'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        $group->post('/clients', [ClientController::class, 'create'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        $group->put('/clients/{IdClient}', [ClientController::class, 'update'])
            ->add(new RoleMiddleware(['admin', 'employe']));

    })->add(new AuthMiddleware());
};
<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Security\AuthMiddleware;
use App\Security\RoleMiddleware;
use App\RappelController;

return function (App $app) {
    $app->get('/ping', function ($request, $response) {
        $response->getBody()->write("Pong ! Slim est bien réveillé.");
        return $response;
    });

    $app->group('/api', function (RouteCollectorProxy $group) {

        // GET — tous les rappels
        $group->get('/rappels', [RappelController::class, 'getAll'])
            ->add(new RoleMiddleware(['admin']));
        // POST - Creer un rappels
        $group->post('/rappels', [RappelController::class, 'create'])
            ->add(new RoleMiddleware(['admin']));

        /*
        $group->get('/vehicules/{numSerie}', [VehiculeController::class, 'getOne'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        
        $group->put('/vehicules/{numSerie}', [VehiculeController::class, 'update'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        $group->delete('/vehicules/{numSerie}', [VehiculeController::class, 'delete'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        */

    })->add(new AuthMiddleware());
};
<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Security\AuthMiddleware;
use App\Security\RoleMiddleware;
use App\VehiculeController;

return function (App $app) {
    $app->get('/ping', function ($request, $response) {
        $response->getBody()->write("Pong ! Slim est bien réveillé.");
        return $response;
    });

    $app->get('/vehiculesWithFilters', [VehiculeController::class, 'getVehiculesWithFilters']);

    $app->group('/api', function (RouteCollectorProxy $group) {

        // GET liste — tous les connectés
        $group->get('/vehicules', [VehiculeController::class, 'list']);
        
        // Tout le reste — admin et employe seulement
        $group->get('/vehicules/{numSerie}', [VehiculeController::class, 'getOne'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        $group->post('/vehicules', [VehiculeController::class, 'create'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        $group->put('/vehicules/{numSerie}', [VehiculeController::class, 'update'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        $group->delete('/vehicules/{numSerie}', [VehiculeController::class, 'delete'])
            ->add(new RoleMiddleware(['admin', 'employe']));
        
    })->add(new AuthMiddleware());
};
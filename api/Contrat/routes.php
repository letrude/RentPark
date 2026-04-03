<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Security\AuthMiddleware;
use App\Security\RoleMiddleware;
use App\ContratController;

return function (App $app) {
    $app->get('/ping', function ($request, $response) {
        $response->getBody()->write("Pong ! Le service Contrat est bien réveillé.");
        return $response;
    });

    $app->group('/api', function (RouteCollectorProxy $group) {

        $group->get('/contrat', [ContratController::class, 'list']);

        $group->post('/contrat', [ContratController::class, 'create'])
            ->add(new RoleMiddleware(['admin', 'employe']));

        $group->put('/contrat/{id}', [ContratController::class, 'update'])
            ->add(new RoleMiddleware(['admin', 'employe']));

        $group->patch('/contrat/{id}', [ContratController::class, 'patchDateFin'])
            ->add(new RoleMiddleware(['admin', 'employe']));

        $group->patch('/contrat/{id}/statut', [ContratController::class, 'patchStatut'])
            ->add(new RoleMiddleware(['admin', 'employe']));

        $group->delete('/contrat/{id}', [ContratController::class, 'delete'])
            ->add(new RoleMiddleware(['admin', 'employe']));

        $group->get('/contrat/{id}', [ContratController::class, 'getById'])
            ->add(new RoleMiddleware(['admin', 'employe']));

    })->add(new AuthMiddleware());
};
<?php

use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Security\AuthMiddleware;
use App\Security\RoleMiddleware;
use App\UserController;

return function (App $app) {

    $app->get('/ping', function ($request, $response) {
        $response->getBody()->write("Pong ! Slim est bien réveillé.");
        return $response;
    });

    $app->group('/api', function (RouteCollectorProxy $group) {

        $group->get('/utilisateurs', [UserController::class, 'getAll'])
            ->add(new RoleMiddleware(['admin', 'employe']));

        $group->get('/utilisateurs/{id}', [UserController::class, 'getOne'])
            ->add(new RoleMiddleware(['admin', 'employe']));

        $group->post('/utilisateurs', [UserController::class, 'create'])
            ->add(new RoleMiddleware(['admin', 'employe']));
            
        $group->put('/utilisateurs/{id}', [UserController::class, 'update'])
            ->add(new RoleMiddleware(['admin', 'employe']));
            
        $group->delete('/utilisateurs/{id}', [UserController::class, 'delete'])
            ->add(new RoleMiddleware(['admin', 'employe'])); 

    })->add(new AuthMiddleware()); 

    $app->any('/{routes:.+}', function ($request, $response) {
        $debugInfo = [
            '1_MESSAGE' => 'Route non reconnue par Slim',
            '2_URI_COMPLETE' => (string) $request->getUri(),
            '3_CHEMIN_COMPRIS_PAR_SLIM' => $request->getUri()->getPath(),
            '4_BASE_PATH' => $_SERVER['SCRIPT_NAME'] ?? 'Inconnu'
        ];
        $response->getBody()->write(json_encode($debugInfo, JSON_UNESCAPED_SLASHES));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
    });
};
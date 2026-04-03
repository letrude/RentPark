<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Security\AuthMiddleware;
use App\Security\RoleMiddleware;
use App\StatsController;

return function (App $app) {
    $app->get('/ping', function ($request, $response) {
        $response->getBody()->write("Pong ! Slim est bien réveillé.");
        return $response;
    });

    $app->group('/api', function (RouteCollectorProxy $group) {

        $group->get('/stats/total-users', [StatsController::class, 'getTotalUsers'])
            ->add(new RoleMiddleware(['admin']));

        $group->get('/stats/voiture-plus-louee', [StatsController::class, 'getMostRentedCar'])
            ->add(new RoleMiddleware(['admin']));

        $group->get('/stats/revenus-mensuel', [StatsController::class, 'getMonthlyIncome'])
            ->add(new RoleMiddleware(['admin']));

    })->add(new AuthMiddleware());
};
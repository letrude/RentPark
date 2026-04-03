<?php

namespace App;

use Psr\Http\Message\ResponseInterface as SlimResponse;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Security\JwtService;
use App\Middleware\Response;

class StatsController
{
    private $gateway;

    public function __construct()
    {
        $databaseFactory = require __DIR__ . '/Config/database.php';

        try {
            $connectionWrapper = $databaseFactory();

            // Extraction PDO
            if (method_exists($connectionWrapper, 'getPdo')) {
                $conn = $connectionWrapper->getPdo();
            } else {
                $conn = $connectionWrapper;
            }

            if (!$conn instanceof \PDO) {
                throw new \Exception("L'instance de connexion n'est pas un objet PDO valide.");
            }

            $this->gateway = new StatsGateway($conn);

        } catch (\Exception $e) {
            echo json_encode([
                "status" => "error",
                "message" => "Problème de configuration DB : " . $e->getMessage()
            ]);
            exit;
        }
    }

    /**
     * GET /stats/total-users
     */
    public function getTotalUsers(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $total = $this->gateway->getTotalUsers();
            $response->getBody()->write(json_encode(['total_users' => $total]));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'error' => 'Erreur lors du comptage des utilisateurs : ' . $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);
        }
    }

    /**
     * GET /stats/voiture-plus-louee
     */
    public function getMostRentedCar(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $car = $this->gateway->getMostRentedCar();
            $response->getBody()->write(json_encode(['voiture_plus_louee' => $car]));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'error' => 'Erreur lors de la récupération de la voiture la plus louée : ' . $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);
        }
    }

    /**
     * GET /stats/revenus-mensuel
     */
    public function getMonthlyIncome(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $income = $this->gateway->getMonthlyIncome();
            $response->getBody()->write(json_encode(['monthlyIncome' => $income]));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'error' => 'Erreur lors du calcul du revenu mensuel : ' . $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);
        }
    }
}
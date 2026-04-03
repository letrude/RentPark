<?php

namespace App;

use Psr\Http\Message\ResponseInterface as SlimResponse;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Security\JwtService;
use App\Middleware\Response;

class PlanningController
{
    
    private $model;
    private $gateway;
    private $conn;

    public function __construct()
    {
        $databaseFactory = require __DIR__ . '/Config/database.php';
        
        try {
            $connectionWrapper = $databaseFactory();

            // Extraction PDO
            if (method_exists($connectionWrapper, 'getPdo')) {
                $this->conn = $connectionWrapper->getPdo();
            } else {
                $this->conn = $connectionWrapper;
            }

            if (!$this->conn instanceof \PDO) {
                throw new \Exception("L'instance de connexion n'est pas un objet PDO valide.");
            }

            // Timeout PDO pour éviter blocage
            $this->conn->setAttribute(\PDO::ATTR_TIMEOUT, 5);

            $this->gateway = new PlanningGateway($this->conn);
            $this->model = new PlanningModel($this->gateway);

        } catch (\Exception $e) {
            // Retourne une réponse JSON d'erreur directement
            echo json_encode([
                "status" => "error",
                "message" => "Problème de configuration DB : " . $e->getMessage()
            ]);
            exit;
        }
    }

    /**
     * Récupère le planning (GET /planning-mensuel)
     */

    public function getPlanningMensuel(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $planning = $this->model->getPlanningMensuel();
            
            return Response::success($planning, 200);
        } catch (\Exception $e) {
            return Response::error("Aucun planning trouvé : " . $e->getMessage(), 404);
        }
    }
}
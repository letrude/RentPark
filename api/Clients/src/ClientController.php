<?php

namespace App;

use Psr\Http\Message\ResponseInterface as SlimResponse;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\ClientGateway;
use App\ClientModel;
use App\Security\JwtService;
use App\Middleware\Response;

class ClientController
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

            $this->gateway = new ClientGateway($this->conn);
            $this->model = new ClientModel($this->gateway);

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
 * Récupère un véhicule (GET /clients/{IdClient})
 */
public function getOne(Request $request, SlimResponse $response, array $args): SlimResponse
{
    try {
        $IdClient = $args['IdClient'];
        $Client = $this->model->getOne($IdClient);
        return Response::success($Client, 200);
    } catch (\Exception $e) {
        return Response::error("Client non trouvé : " . $e->getMessage(), 404);
    }
}

    /**
     * Liste les véhicules (GET /clients)
     */
    public function list(Request $request, SlimResponse $response): SlimResponse
    {
        try {
            $Client = $this->model->getAll();
            return Response::success($Client, 200);
        } catch (\Exception $e) {
            return Response::error("Erreur récupération clients : " . $e->getMessage(), 500);
        }
    }

    /**
     * Crée un véhicule (POST /clients)
     */
    public function create(Request $request, SlimResponse $response): SlimResponse
    {
        try {
            $data = $request->getParsedBody();
            $newClientId = $this->model->createClient($data);
            return Response::success([
                "status" => "success", 
                "message" => "Client créé avec succès",
                "idClient" => $newClientId
            ], 201);
        } catch (\Exception $e) {
            return Response::error("Erreur création Client : " . $e->getMessage(), 500);
        }
    }

    /**
     * Met à jour un véhicule (PUT /clients/{IdClient})
     */
    public function update(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $IdClient = $args['IdClient'];
            $data = $request->getParsedBody();
            $this->model->updateClient($IdClient, $data);
            return Response::success(["status" => "success", "message" => "Client mis à jour"], 200);
        } catch (\Exception $e) {
            return Response::error("Erreur mise à jour client : " . $e->getMessage(), 500);
        }
    }

}
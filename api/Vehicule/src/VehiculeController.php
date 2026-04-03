<?php

namespace App;

use Psr\Http\Message\ResponseInterface as SlimResponse;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\VehiculeGateway;
use App\VehiculeModel;
use App\Security\JwtService;
use App\Middleware\Response;

class VehiculeController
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

            $this->gateway = new VehiculeGateway($this->conn);
            $this->model = new VehiculeModel($this->gateway);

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
 * Récupère un véhicule (GET /vehicules/{numSerie})
 */
public function getOne(Request $request, SlimResponse $response, array $args): SlimResponse
{
    try {
        $numSerie = $args['numSerie'];
        $vehicule = $this->model->getOne($numSerie);
        return Response::success($vehicule, 200);
    } catch (\Exception $e) {
        return Response::error("Véhicule non trouvé : " . $e->getMessage(), 404);
    }
}

    /**
     * Liste les véhicules (GET /vehicules)
     */
    public function list(Request $request, SlimResponse $response): SlimResponse
    {
        try {
            $nom = $request->getQueryParams()['nom'] ?? null;
            $vehicules = $this->model->getAll($nom);
            return Response::success($vehicules, 200);
        } catch (\Exception $e) {
            return Response::error("Erreur récupération véhicules : " . $e->getMessage(), 500);
        }
    }

    /**
     * Crée un véhicule (POST /vehicules)
     */
    public function create(Request $request, SlimResponse $response): SlimResponse
    {
        try {
            $data = $request->getParsedBody();
            $this->model->createVehicule($data);
            return Response::success(["status" => "success", "message" => "Véhicule créé"], 201);
        } catch (\Exception $e) {
            return Response::error("Erreur création véhicule : " . $e->getMessage(), 500);
        }
    }

    /**
     * Met à jour un véhicule (PUT /vehicules/{numSerie})
     */
    public function update(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $numSerie = $args['numSerie'];
            $data = $request->getParsedBody();
            $this->model->updateVehicule($numSerie, $data);
            return Response::success(["status" => "success", "message" => "Véhicule mis à jour"], 200);
        } catch (\Exception $e) {
            return Response::error("Erreur mise à jour véhicule : " . $e->getMessage(), 500);
        }
    }

    /**
     * Supprime un véhicule (DELETE /vehicules/{numSerie})
     */
    public function delete(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $numSerie = $args['numSerie'];
            $this->model->delete($numSerie);
            return Response::success(["status" => "success", "message" => "Véhicule supprimé"], 200);
        } catch (\Exception $e) {
            return Response::error("Erreur suppression véhicule : " . $e->getMessage(), 500);
        }
    }

    public function getVehiculesWithFilters(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $params = $request->getQueryParams();

            $dateDebut = $params['date_depart'] ?? null;
            $dateFin = $params['date_retour'] ?? null;
            $boiteFiltre    = $params['boite'] ?? null;
            $energieFiltre  = $params['energie'] ?? null;

            // En gros ca sert a vérifier si c'est vide avant de cast en float
            $prixMin = isset($params['prix_min']) && $params['prix_min'] !== '' ? (float)$params['prix_min'] : null;
            $prixMax = isset($params['prix_max']) && $params['prix_max'] !== '' ? (float)$params['prix_max'] : null;

            $vehicules = $this->model->getVehiculesWithFilters($dateDebut, $dateFin, $boiteFiltre, $energieFiltre, $prixMin, $prixMax);
            return Response::success($vehicules, 200);
            
        } catch (\Exception $e) {
            return Response::error("Erreur recherche de véhicule disponible : " . $e->getMessage(), 500);
        }
    }
}

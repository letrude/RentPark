<?php

namespace App;

use Psr\Http\Message\ResponseInterface as SlimResponse;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Security\JwtService;
use App\Middleware\Response;

class RappelController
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

            $this->gateway = new RappelGateway($this->conn);
            $this->model = new RappelModel($this->gateway);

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
     * Récupère les rappels (GET /rappels)
     */
    public function getAll(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $rappels = $this->model->getAll();
            return Response::success($rappels, 200);
        } catch (\Exception $e) {
            return Response::error("Aucun rappel trouvé : " . $e->getMessage(), 404);
        }
    }

    /**
     * Creer un rappel (Post /rappels)
     */
    public function create(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $data = $request->getParsedBody();
            $this->model->createRappel($data);
            return Response::success(["status" => "success", "message" => "Rappel créé"], 201);
        } catch (\Exception $e) {
            return Response::error("Erreur création rappel : " . $e->getMessage(), 500);
        }
    }
}

/*
   
    // POST : Ajouter un rappel personnalisé
    $app->post('/rappel', function (Request $request, Response $response, $args) use ($conn) {
        $data = $request->getParsedBody();

        if (empty($data['Titre']) || empty($data['Description']) || empty($data['Date'])) {
            $response->getBody()->write(json_encode([
                'error' => 'Les champs Titre, Description et Date sont obligatoires.'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        $sql = "INSERT INTO Rappel (Titre, Description, Date) VALUES (:titre, :description, :date)";
        $params = [
            ':titre' => [$data['Titre'], \PDO::PARAM_STR],
            ':description' => [$data['Description'], \PDO::PARAM_STR],
            ':date' => [$data['Date'], \PDO::PARAM_STR]
        ];

        try {
            $conn->executeQuery($sql, $params);
            $response->getBody()->write(json_encode([
                'message' => 'Rappel ajouté avec succès'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'error' => 'Erreur lors de l\'ajout du rappel : ' . $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);
        }
    });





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







    


    $app->put('/contrat/{id}', function (Request $request, Response $response, $args) use ($conn) {
        $id = (int) $args['id'];
        $data = $request->getParsedBody();

        if (empty($data['DateDebut']) || empty($data['DateFin']) || empty($data['Vehicule']) || empty($data['Client'])) {
            $response->getBody()->write(json_encode(['error' => 'Champs obligatoires manquants']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        $sql = "UPDATE Contrat SET DateDebut = :dateDebut, DateFin = :dateFin, IdVehicule = :vehicule, IdClient = :client WHERE idContrat = :id";
        $params = [
            ':dateDebut' => [$data['DateDebut'], \PDO::PARAM_STR],
            ':dateFin' => [$data['DateFin'], \PDO::PARAM_STR],
            ':vehicule' => [$data['Vehicule'], \PDO::PARAM_STR],
            ':client' => [$data['Client'], \PDO::PARAM_INT],
            ':id' => [$id, \PDO::PARAM_INT]
        ];

        try {
            $conn->executeQuery($sql, $params);
            $response->getBody()->write(json_encode(['message' => 'Contrat mis à jour avec succès']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode(['error' => 'Erreur : ' . $e->getMessage()]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);
        }
    });

    $app->patch('/contrat/{id}/statut', function (Request $request, Response $response, $args) use ($conn) {
        $id = $args['id'];
        $data = $request->getParsedBody();

        if (empty($data['Statut'])) {
            $response->getBody()->write(json_encode(['error' => 'Le champ Statut est obligatoire.']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        $sql = "UPDATE Contrat SET Statut = :statut WHERE idContrat = :id";
        $params = [
            'statut' => $data['Statut'],
            'id' => $id
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);

            $response->getBody()->write(json_encode([
                'message' => 'Statut du contrat mis à jour avec succès'
            ]));

            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);

        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'error' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);
        }
    });
    */
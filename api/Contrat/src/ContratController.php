<?php
namespace App;

use Psr\Http\Message\ResponseInterface as SlimResponse;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\ContratGateway;
use App\ContratModel;
use App\Middleware\Response;

class ContratController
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

            $this->conn->setAttribute(\PDO::ATTR_TIMEOUT, 5);

            $this->gateway = new ContratGateway($this->conn);
            $this->model = new ContratModel($this->gateway);

        } catch (\Exception $e) {
            echo json_encode([
                "status" => "error",
                "message" => "Problème de configuration DB : " . $e->getMessage()
            ]);
            exit;
        }
    }

    public function list(Request $request, SlimResponse $response): SlimResponse
    {
        try {
            $contrats = $this->model->getAll();
            return Response::success($contrats, 200);
        } catch (\Exception $e) {
            return Response::error("Erreur récupération contrats : " . $e->getMessage(), 500);
        }
    }

    public function getById(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $id = (int) $args['id'];
            if ($id <= 0) {
                return Response::error("ID invalide", 400);
            }
            
            $contrat = $this->model->getOne($id);
            
            return Response::success($contrat, 200);
        } catch (\Exception $e) {
            $status = strpos($e->getMessage(), 'introuvable') !== false ? 404 : 500;
            return Response::error("Erreur : " . $e->getMessage(), $status);
        }
    }

    public function create(Request $request, SlimResponse $response): SlimResponse
    {
        try {
            $data = $request->getParsedBody();
            $this->model->createContrat($data);
            return Response::success(["message" => "Contrat créé avec succès"], 201);
        } catch (\Exception $e) {
            $status = strpos($e->getMessage(), 'obligatoires') !== false ? 400 : 500;
            return Response::error("Erreur création contrat : " . $e->getMessage(), $status);
        }
    }

    public function update(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $id = (int) $args['id'];
            $data = $request->getParsedBody();

            if (empty($data['DateDebut']) || empty($data['DateFin']) || empty($data['IdVehicule']) || empty($data['IdClient'])) {
                return Response::error('Champs obligatoires manquants', 400);
            }

            $this->model->updateContrat($id, $data);
            return Response::success(["message" => "Contrat mis à jour avec succès"], 200);
        } catch (\Exception $e) {
            return Response::error("Erreur mise à jour contrat : " . $e->getMessage(), 500);
        }
    }

    public function patchDateFin(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $id = (int) $args['id'];
            $data = $request->getParsedBody();

            if (empty($data['DateFin'])) {
                return Response::error('Le champ DateFin est obligatoire.', 400);
            }

            $this->model->updateDateFin($id, $data['DateFin']);
            return Response::success(["message" => "Date de fin du contrat mise à jour avec succès"], 200);
        } catch (\Exception $e) {
            $status = strpos($e->getMessage(), 'Impossible de modifier') !== false ? 403 : (strpos($e->getMessage(), 'introuvable') !== false ? 404 : 500);
            return Response::error("Erreur : " . $e->getMessage(), $status);
        }
    }

    public function patchStatut(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $id = (int) $args['id'];
            $data = $request->getParsedBody();

            if (empty($data['Statut'])) {
                return Response::error('Le champ Statut est obligatoire.', 400);
            }

            $this->model->updateStatut($id, $data['Statut']);
            return Response::success(["message" => "Statut du contrat mis à jour avec succès"], 200);
        } catch (\Exception $e) {
            return Response::error("Erreur lors de la mise à jour : " . $e->getMessage(), 500);
        }
    }

    public function delete(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $id = (int) $args['id'];
            if ($id <= 0)
                return Response::error("ID invalide", 400);

            $this->model->delete($id);
            return Response::success(["message" => "Contrat supprimé avec succès"], 200);
        } catch (\Exception $e) {
            $status = strpos($e->getMessage(), 'non trouvé') !== false ? 404 : 500;
            return Response::error("Erreur suppression : " . $e->getMessage(), $status);
        }
    }
}
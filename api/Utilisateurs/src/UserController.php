<?php
namespace App;

use Psr\Http\Message\ResponseInterface as SlimResponse;
use Psr\Http\Message\ServerRequestInterface as Request;

use App\UserGateway;
use App\UserModel;
use App\Security\JwtService;
use App\Middleware\Response;

class UserController {
    private $model;
    private $gateway;
    private $conn;

    public function __construct()
    {
        $databaseFactory = require __DIR__ . '/Config/database.php';
        
        try {
            $connectionWrapper = $databaseFactory();

            if (method_exists($connectionWrapper, 'getPdo')) {
                $this->conn = $connectionWrapper->getPdo();
            } else {
                $this->conn = $connectionWrapper;
            }

            if (!$this->conn instanceof \PDO) {
                throw new \Exception("L'instance de connexion n'est pas un objet PDO valide.");
            }

            $this->conn->setAttribute(\PDO::ATTR_TIMEOUT, 5);

            $this->gateway = new UserGateway($this->conn);
            $this->model = new UserModel($this->gateway);

        } catch (\Exception $e) {
            echo json_encode([
                "status" => "error",
                "message" => "Problème de configuration DB : " . $e->getMessage()
            ]);
            exit;
        }
    }

    public function getAll(Request $request, SlimResponse $response): SlimResponse 
    {
        try {
            $params = $request->getQueryParams();
            $nom = $params['nom'] ?? null;
            $users = $this->model->getAll($nom);
        
            $role = $_SERVER['USER']['role'] ?? 'guest';

            $result = array_map(function ($v) use ($role) {
                $id = $v['id'] ?? $v['Id'] ?? null; 
                if ($id) {
                    $v['_links'] = UserLinks::build($id, $role);
                }
                return $v;
            }, $users);

            return Response::success($result, 200);
        } catch (\Exception $e) {
            return Response::error("Erreur récupération utilisateurs : " . $e->getMessage(), 500);
        }
    }

    public function getOne(Request $request, SlimResponse $response, array $args): SlimResponse
    {
        try {
            $user = $this->model->getOne($args['id']);
            $role = $_SERVER['USER']['role'] ?? 'guest';
            
            $id = $user['id'] ?? $user['Id'] ?? $args['id'];
            $user['_links'] = UserLinks::build($id, $role);

            return Response::success($user, 200);
        } catch (\Exception $e) {
            return Response::error("Utilisateur non trouvé : " . $e->getMessage(), 404);
        }
    }

    public function delete(Request $request, SlimResponse $response, array $args): SlimResponse 
    {
        try {
            $id = $args['id'];
            $this->model->delete($id);
            return Response::success(["status" => "success", "message" => "Utilisateur supprimé"], 200);
        } catch (\Exception $e) {
            return Response::error("Erreur lors de la suppression : " . $e->getMessage(), 500);
        }
    }
    
    public function update(Request $request, SlimResponse $response, array $args): SlimResponse 
    {
        try {
            $id = $args['id']; 
            $data = $request->getParsedBody();
            
            $this->model->update($id, $data);
            return Response::success(["status" => "success", "message" => "Utilisateur mis à jour"], 200);
        } catch (\Exception $e) {
            return Response::error("Erreur de mise à jour : " . $e->getMessage(), 500);
        }
    }

    public function create(Request $request, SlimResponse $response): SlimResponse 
    {
        try {
            $data = $request->getParsedBody();
    
            $this->model->create($data);
    
            return Response::success(["status" => "success", "message" => "Utilisateur créé avec succès"], 201);
            
        } catch (\Exception $e) {
            return Response::error("Erreur création Utilisateur : " . $e->getMessage(), 500);
        }
    }
}
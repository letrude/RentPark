<?php
namespace App;

use Psr\Http\Message\ResponseInterface as SlimResponse;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\JwtService;
use App\Middleware\Response;

class AuthController
{
    private $model;
    private $gateway;
    private $conn;

    public function __construct()
    {
        $databaseFactory = require __DIR__ . '/config/database.php';
        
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
            $this->gateway = new AuthGateway($this->conn);
            $this->model = new AuthModel($this->gateway);

        } catch (\Exception $e) {
            echo json_encode([
                "status" => "error",
                "message" => "Problème de configuration DB : " . $e->getMessage()
            ]);
            exit;
        }
    }

    public function login(Request $request, SlimResponse $response): SlimResponse
    {
        $data = $request->getParsedBody();
        if (empty($data)) {
            $data = json_decode((string)$request->getBody(), true) ?? [];
        }
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        try {
            $user = $this->model->authenticate($username, $password);

            if (!$user) {
                return Response::error("Identifiants incorrects", 401);
            }

            $token = JwtService::generate([
                "id" => $user['id'], 
                "role" => $user['role']
            ]);

            return Response::success([
                "status" => "success",
                "token" => $token,
                "user" => [
                    "username" => $user['username'],
                    "role" => $user['role']
                ]
            ], 200);

        } catch (\Exception $e) {
            return Response::error("Erreur lors du login : " . $e->getMessage(), 500);
        }
    }

    public function inscription(Request $request, SlimResponse $response): SlimResponse
    {
        $data = $request->getParsedBody();
        if (empty($data)) {
            $data = json_decode((string)$request->getBody(), true) ?? [];
        }

        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';
        $role     = $data['role'] ?? 'user';

        if (empty($username) || empty($password)) {
            return Response::error("Username et password requis.", 400);
        }

        if ($role === 'admin') {
            $authHeader = $request->getHeaderLine('Authorization');
            if (!$authHeader) {
                return Response::error("Seul un admin peut créer un compte admin.", 403);
            }
            $token = str_replace("Bearer ", "", $authHeader);
            try {
                $decoded = JwtService::decode($token);
                if ($decoded->role !== 'admin') {
                    return Response::error("Seul un admin peut créer un compte admin.", 403);
                }
            } catch (\Exception $e) {
                return Response::error("Token invalide.", 401);
            }
        }

        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $this->model->insertUser($username, $hash, $role);
            return Response::success(["message" => "Utilisateur créé avec succès"], 201);
        } catch (\Exception $e) {
            return Response::error($e->getMessage(), 500);
        }
    }
}
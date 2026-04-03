<?php
namespace App\Security;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

class RoleMiddleware
{
    private array $allowedRoles;

    public function __construct(array $allowedRoles)
    {
        $this->allowedRoles = $allowedRoles;
    }

    public function __invoke(Request $request, RequestHandler $handler): SlimResponse
    {
        $userRole = $_SERVER['USER']['role'] ?? 'guest';

        if (!in_array($userRole, $this->allowedRoles)) {
            $response = new SlimResponse();
            $response->getBody()->write(json_encode([
                "status" => "error",
                "message" => "Accès refusé : rôle insuffisant pour cette action."
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }
        return $handler->handle($request);
    }
}
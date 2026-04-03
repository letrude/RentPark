<?php
namespace App\Security;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Psr\Http\Message\ResponseInterface as ResponseInterface;
use App\Middleware\Response;

class RoleMiddleware
{
    private array $roles;

    public function __construct(array $roles)
    {
        $this->roles = $roles;
    }

    public function __invoke(Request $request, Handler $handler): ResponseInterface
    {
        $user = $_SERVER['USER'] ?? null;
        if (!$user || !in_array($user['role'], $this->roles)) {
            return Response::error("Accès interdit", 403)->withStatus(403);
        }
        return $handler->handle($request);
    }
}
<?php
namespace App\Security;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Psr\Http\Message\ResponseInterface as ResponseInterface;
use App\Middleware\Response; 
use Exception;
use App\Security\JwtService; 


class AuthMiddleware
{
    public function __invoke(Request $request, Handler $handler): ResponseInterface
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (!$authHeader) {
            return Response::error("Token manquant", 401)->withStatus(401);
        }

        $token = str_replace("Bearer ", "", $authHeader);

        try {
            
            $decoded = JwtService::decode($token); 
            $_SERVER['USER'] = (array) $decoded;

            return $handler->handle($request);
        } catch (Exception $e) {
            return Response::error("Token invalide : " . $e->getMessage(), 401)->withStatus(401);
        }
    }
}
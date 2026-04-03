<?php

namespace App\Middleware;

use Slim\Psr7\Response as SlimResponse;

class Response {
    // CHANGE : Retire "void" et ajoute "return"
    public static function success($data, $status = 200): SlimResponse {
        $response = new SlimResponse();
        $response->getBody()->write(json_encode($data));
        
        // IL FAUT RETOURNER LA RÉPONSE
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }

    public static function error($message, $status = 400): SlimResponse {
        $response = new SlimResponse();
        $response->getBody()->write(json_encode(['error' => $message]));
        
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }
}
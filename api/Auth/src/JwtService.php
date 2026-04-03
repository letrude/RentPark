<?php
namespace App;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    private static function getSecret(): string
    {
        return getenv('JWT_SECRET') ?: 'Cette_Phrase_Est_Tres_Longue_Et_Securisee_Pour_Mon_SAE_2026!';
    }

    public static function generate(array $payload): string
    {
        $payload['iat'] = time();
        $payload['exp'] = time() + 604800;
        return JWT::encode($payload, self::getSecret(), 'HS256');
    }

    public static function decode(string $token)
    {
        return JWT::decode($token, new Key(self::getSecret(), 'HS256'));
    }
}
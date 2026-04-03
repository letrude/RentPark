<?php
namespace App;

class AuthModel
{
    private $gateway;

    public function __construct(AuthGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function authenticate(string $username, string $password)
    {
        $user = $this->gateway->findUserByUsername($username);
        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }
        return $user;
    }

    public function insertUser(string $username, string $password, string $role)
    {
        return $this->gateway->insertUser($username, $password, $role);
    }
}
<?php
namespace App;

class AuthGateway
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findUserByUsername(string $username)
    {
        $this->conn->executeQuery(
            "SELECT id, username, password, role FROM users WHERE username = :username",
            [':username' => [$username, \PDO::PARAM_STR]]
        );
        $results = $this->conn->getResults();
        return !empty($results) ? $results[0] : null;
    }

    public function insertUser(string $username, string $password, string $role)
    {
        $this->conn->executeQuery(
            "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)",
            [
                ':username' => [$username, \PDO::PARAM_STR],
                ':password' => [$password, \PDO::PARAM_STR],
                ':role'     => [$role,     \PDO::PARAM_STR]
            ]
        );
    }
}
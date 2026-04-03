<?php
namespace App;

class UserGateway
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findAll(?string $nom = null)
    {
        $sql = "SELECT * FROM users";
        $params = [];
        
        if ($nom) {
            $sql .= " WHERE username LIKE :nom";
            $params[':nom'] = ["%$nom%", \PDO::PARAM_STR];
        }
        
        $this->conn->executeQuery($sql, $params);
        return $this->conn->getResults();
    }

    public function findById(string $id)
    {
        $this->conn->executeQuery(
            "SELECT * FROM users WHERE id = :id",
            [':id' => [$id, \PDO::PARAM_STR]]
        );
        return $this->conn->getResults();
    }

    public function findByUsername(string $username)
    {
        $this->conn->executeQuery(
            "SELECT * FROM users WHERE username = :username",
            [':username' => [$username, \PDO::PARAM_STR]]
        );
        return $this->conn->getResults();
    }

    public function create(array $data)
    {
        $sql = "INSERT INTO users (username, password, role) 
                VALUES (:username, :password, :role)";

        $params = [
            ':username' => [$data['username'], \PDO::PARAM_STR],
            ':password' => [$data['password'], \PDO::PARAM_STR],
            ':role'     => [$data['role'] ?? 'employe', \PDO::PARAM_STR],
        ];

        return $this->conn->executeQuery($sql, $params);
    }

    public function update(string $id, array $data)
    {
        $setClauses = [];
        $params = [':id' => [$id, \PDO::PARAM_STR]];

        foreach ($data as $field => $value) {
            $setClauses[] = "$field = :$field";
            $params[":$field"] = [$value, \PDO::PARAM_STR];
        }

        $sql = "UPDATE users SET " . implode(', ', $setClauses) . " WHERE id = :id";
        return $this->conn->executeQuery($sql, $params);
    }

    public function delete(string $id)
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $params = [':id' => [$id, \PDO::PARAM_STR]];
        return $this->conn->executeQuery($sql, $params);
    }
}
<?php
namespace App;

class clientGateway
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findAll()
    {
        $sql = "SELECT * FROM Client";
        $params = [];
        $this->conn->executeQuery($sql, $params);
        return $this->conn->getResults();
    }

    public function findById(string $IdClient)
    {
        $this->conn->executeQuery(
            "SELECT * FROM Client WHERE IdClient = :IdClient",
            [':IdClient' => [$IdClient, \PDO::PARAM_STR]]
        );
        return $this->conn->getResults();
    }

    public function create(array $data)
{
    // Si IdClient est fourni, on l'inclut (pour les cas où ce n'est pas AUTO_INCREMENT)
    if (!empty($data['IdClient'])) {
        $sql = "INSERT INTO Client (IdClient, Nom, Prenom, DateNaiss, Nationalite, NumTel, Email, NumPermis, Commentaire) 
                VALUES (:IdClient, :Nom, :Prenom, :DateNaiss, :Nationalite, :NumTel, :Email, :NumPermis, :Commentaire)";
        
        $params = [
            ':IdClient'     => [$data['IdClient'], \PDO::PARAM_INT],
            ':Nom'          => [$data['Nom'], \PDO::PARAM_STR],
            ':Prenom'       => [$data['Prenom'], \PDO::PARAM_STR],
            ':DateNaiss'    => [$data['DateNaiss'], \PDO::PARAM_STR],
            ':Nationalite'  => [$data['Nationalite'], \PDO::PARAM_STR],
            ':NumTel'       => [$data['NumTel'], \PDO::PARAM_STR],
            ':Email'        => [$data['Email'], \PDO::PARAM_STR],
            ':NumPermis'    => [$data['NumPermis'], \PDO::PARAM_STR],
            ':Commentaire'  => [$data['Commentaire'] ?? null, \PDO::PARAM_STR]
        ];
    } else {
        // Si pas d'IdClient, on laisse l'AUTO_INCREMENT générer
        $sql = "INSERT INTO Client (Nom, Prenom, DateNaiss, Nationalite, NumTel, Email, NumPermis, Commentaire) 
                VALUES (:Nom, :Prenom, :DateNaiss, :Nationalite, :NumTel, :Email, :NumPermis, :Commentaire)";

        $params = [
            ':Nom'          => [$data['Nom'], \PDO::PARAM_STR],
            ':Prenom'       => [$data['Prenom'], \PDO::PARAM_STR],
            ':DateNaiss'    => [$data['DateNaiss'], \PDO::PARAM_STR],
            ':Nationalite'  => [$data['Nationalite'], \PDO::PARAM_STR],
            ':NumTel'       => [$data['NumTel'], \PDO::PARAM_STR],
            ':Email'        => [$data['Email'], \PDO::PARAM_STR],
            ':NumPermis'    => [$data['NumPermis'], \PDO::PARAM_STR],
            ':Commentaire'  => [$data['Commentaire'] ?? null, \PDO::PARAM_STR]
        ];
    }
 
    if (!$this->conn->executeQuery($sql, $params)) {
        throw new \Exception("Échec de l'insertion du client en base de données");
    }
    
    return $this->conn->getLastInsertId();
}

    public function update(string $IdClient, array $data)
{
    $setClauses = [];
    $params = [':IdClient' => [$IdClient, \PDO::PARAM_STR]];

    foreach ($data as $field => $value) {
        $setClauses[] = "$field = :$field";
        $params[":$field"] = [$value, \PDO::PARAM_STR];
    }

    $sql = "UPDATE Client SET " . implode(', ', $setClauses) . " WHERE IdClient = :IdClient";
    return $this->conn->executeQuery($sql, $params);
}


}
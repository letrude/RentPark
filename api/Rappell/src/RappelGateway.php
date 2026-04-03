<?php
namespace App;

class RappelGateway
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findAll()
    {
        $sql = "SELECT * FROM Rappel ORDER BY Date ASC";
        $this->conn->executeQuery($sql);
        return $this->conn->getResults();
    }

    public function create(array $data)
    {
        $sql = "INSERT INTO Rappel (Titre, Description, Date) 
                VALUES (:titre, :description, :date)";

        $params = [
            ':titre'       => [$data['Titre'], \PDO::PARAM_STR],
            ':description' => [$data['Description'], \PDO::PARAM_STR],
            ':date'        => [$data['Date'], \PDO::PARAM_STR],
            ];

        return $this->conn->executeQuery($sql, $params);
    }
}
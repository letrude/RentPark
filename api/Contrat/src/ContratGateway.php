<?php
namespace App;

class ContratGateway
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findAll()
    {
        $this->conn->executeQuery("SELECT * FROM Contrat");
        return $this->conn->getResults();
    }

    public function findById(int $id)
    {
        $this->conn->executeQuery(
            "SELECT * FROM Contrat WHERE idContrat = :idContrat",
            [':idContrat' => [$id, \PDO::PARAM_INT]]
        );
        return $this->conn->getResults();
    }

    public function create(array $data)
    {
        $sql = "INSERT INTO Contrat (DateDebut, DateFin, Statut, IdClient, EtatAvant, EtatApres, IdVehicule, Marque, NomModele, AnneeModele) 
                VALUES (:dateDebut, :dateFin, :statut, :idClient, :etatAvant, :etatApres, :idVehicule, :marque, :nomModele, :anneeModele)";

        $params = [
            ':dateDebut' => [$data['DateDebut'], \PDO::PARAM_STR],
            ':dateFin' => [$data['DateFin'], \PDO::PARAM_STR],
            ':statut' => [$data['Statut'] ?? 'EnCoursValidation', \PDO::PARAM_STR],
            ':idClient' => [$data['IdClient'] ?? null, \PDO::PARAM_INT],
            ':etatAvant' => [$data['EtatAvant'] ?? null, \PDO::PARAM_INT],
            ':etatApres' => [$data['EtatApres'] ?? null, \PDO::PARAM_INT],
            ':idVehicule' => [$data['IdVehicule'] ?? null, \PDO::PARAM_STR],
            ':marque' => [$data['Marque'] ?? null, \PDO::PARAM_STR],
            ':nomModele' => [$data['NomModele'] ?? null, \PDO::PARAM_STR],
            ':anneeModele' => [$data['AnneeModele'] ?? null, \PDO::PARAM_STR]
        ];

        return $this->conn->executeQuery($sql, $params);
    }

    public function update(int $id, array $data)
    {
        $setClauses = [];
        $params = [':idContrat' => [$id, \PDO::PARAM_INT]];

        foreach ($data as $field => $value) {
            $setClauses[] = "$field = :$field";
            $type = in_array($field, ['IdClient', 'EtatAvant', 'EtatApres']) ? \PDO::PARAM_INT : \PDO::PARAM_STR;
            $params[":$field"] = [$value, $type];
        }

        $sql = "UPDATE Contrat SET " . implode(', ', $setClauses) . " WHERE idContrat = :idContrat";
        return $this->conn->executeQuery($sql, $params);
    }

    public function delete(int $id)
    {
        return $this->conn->executeQuery(
            "DELETE FROM Contrat WHERE idContrat = :idContrat",
            [':idContrat' => [$id, \PDO::PARAM_INT]]
        );
    }
}
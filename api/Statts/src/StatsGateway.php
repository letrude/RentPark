<?php
namespace App;

class StatsGateway
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getTotalUsers()
    {
        $sql = "SELECT COUNT(*) AS totalUsers FROM users";
        $this->conn->executeQuery($sql);
        $result = $this->conn->getResults();
        return isset($result[0]['totalUsers']) ? (int)$result[0]['totalUsers'] : 0;
    }

    public function getMostRentedCar()
    {
        $sql = "
            SELECT v.Marque, v.Nom AS Modele, v.ImagePath, COUNT(*) AS nb_locations FROM Contrat c
            JOIN Vehicule v ON c.IdVehicule = v.NumSerie
            WHERE c.Statut = 'Terminé'
            GROUP BY v.Marque, v.Nom
            ORDER BY nb_locations DESC
            LIMIT 1";
        $this->conn->executeQuery($sql);
        $result = $this->conn->getResults();
        return $result[0] ?? null;
    }

    public function getMonthlyIncome()
    {
        $sql = "
            SELECT SUM(m.Prix) AS total FROM Contrat c
            JOIN Vehicule v ON c.IdVehicule = v.NumSerie
            JOIN Modele m ON m.Marque = v.Marque
            AND m.Nom = v.Nom AND m.Annee = v.Annee
            WHERE MONTH(c.DateDebut) = MONTH(CURRENT_DATE()) AND YEAR(c.DateDebut) = YEAR(CURRENT_DATE())";
        $this->conn->executeQuery($sql);
        $result = $this->conn->getResults();
        return !empty($result) && $result[0]['total'] !== null ? (float)$result[0]['total'] : 0.0;
    }
}
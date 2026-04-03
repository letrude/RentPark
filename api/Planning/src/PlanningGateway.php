<?php
namespace App;

class PlanningGateway
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getPlanningMensuel()
    {
        $sql = "
        SELECT 
            c.DateDebut,
            c.DateFin,
            v.Marque,
            v.Nom
        FROM Contrat c
        JOIN Vehicule v ON v.NumSerie = c.IdVehicule
        WHERE 
            c.DateFin >= CURDATE()
            AND c.DateDebut <= LAST_DAY(CURDATE())
        ORDER BY c.DateDebut ASC
    ";
        $this->conn->executeQuery($sql);
        return $this->conn->getResults();
    }
}
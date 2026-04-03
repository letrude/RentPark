<?php
namespace App;

class VehiculeGateway
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findAll(?string $nom = null)
    {
        $sql = "SELECT * FROM Vehicule";
        $params = [];
        if ($nom) {
            $sql .= " WHERE Nom LIKE :nom";
            $params[':nom'] = ['%' . $nom . '%', \PDO::PARAM_STR];
        }
        $this->conn->executeQuery($sql, $params);
        return $this->conn->getResults();
    }

    public function findByNumSerie(string $numSerie)
    {
        $this->conn->executeQuery(
            "SELECT * FROM Vehicule WHERE NumSerie = :numSerie",
            [':numSerie' => [$numSerie, \PDO::PARAM_STR]]
        );
        return $this->conn->getResults();
    }

    public function create(array $data)
    {
        $sql = "INSERT INTO Vehicule (NumSerie, Energie, NbPlaces, Categorie, Transmission, Boite, Etat, Puissance, Marque, Nom, Annee, IdAssureur, IdFournisseur, Prix, DateAchat, DateExpirationControleTech, DateDernierControleTech, ImagePath, Couleur) 
                VALUES (:numSerie, :energie, :nbPlaces, :categorie, :transmission, :boite, :etat, :puissance, :marque, :nom, :annee, :idAssureur, :idFournisseur, :prix, :dateAchat, :dateExpiration, :dateDernier, :imagePath, :couleur)";

        $params = [
            ':numSerie'       => [$data['NumSerie'], \PDO::PARAM_STR],
            ':energie'        => [$data['Energie'], \PDO::PARAM_STR],
            ':nbPlaces'       => [$data['NbPlaces'], \PDO::PARAM_INT],
            ':categorie'      => [$data['Categorie'], \PDO::PARAM_STR],
            ':transmission'   => [$data['Transmission'], \PDO::PARAM_STR],
            ':boite'          => [$data['Boite'], \PDO::PARAM_STR],
            ':etat'           => [$data['Etat'], \PDO::PARAM_STR],
            ':puissance'      => [$data['Puissance'], \PDO::PARAM_STR],
            ':marque'         => [$data['Marque'], \PDO::PARAM_STR],
            ':nom'            => [$data['Nom'], \PDO::PARAM_STR],
            ':annee'          => [$data['Annee'], \PDO::PARAM_INT],
            ':idAssureur'     => [$data['IdAssureur'], \PDO::PARAM_INT],
            ':idFournisseur'  => [$data['IdFournisseur'], \PDO::PARAM_INT],
            ':prix'           => [$data['Prix'], \PDO::PARAM_STR],
            ':dateAchat'      => [$data['DateAchat'], \PDO::PARAM_STR],
            ':dateExpiration' => [$data['DateExpirationControleTech'], \PDO::PARAM_STR],
            ':dateDernier'    => [$data['DateDernierControleTech'], \PDO::PARAM_STR],
            ':imagePath'      => [$data['ImagePath'], \PDO::PARAM_STR],
            ':couleur'        => [$data['Couleur'], \PDO::PARAM_STR],
        ];

        return $this->conn->executeQuery($sql, $params);
    }

    public function update(string $numSerie, array $data)
    {
        $setClauses = [];
        $params = [':numSerie' => [$numSerie, \PDO::PARAM_STR]];

        foreach ($data as $field => $value) {
            $setClauses[] = "$field = :$field";
            $params[":$field"] = [$value, \PDO::PARAM_STR];
        }

        $sql = "UPDATE Vehicule SET " . implode(', ', $setClauses) . " WHERE NumSerie = :numSerie";
        return $this->conn->executeQuery($sql, $params);
    }

    public function delete(string $numSerie)
    {
        // Vérifie si le véhicule a des contrats actifs ou futurs
        $this->conn->executeQuery(
            "SELECT COUNT(*) as nb FROM Contrat 
            WHERE IdVehicule = :numSerie 
            AND Statut IN ('EnCours', 'EnCoursValidation', 'Validé')
            AND DateFin >= CURDATE()",
            [':numSerie' => [$numSerie, \PDO::PARAM_STR]]
        );
        
        $result = $this->conn->getResults();
        
        if ($result[0]['nb'] > 0) {
            throw new \Exception("Impossible de supprimer : le véhicule a des contrats actifs ou à venir.");
        }

        // Supprime les vieux contrats terminés/annulés liés
        $this->conn->executeQuery(
            "DELETE FROM Contrat WHERE IdVehicule = :numSerie",
            [':numSerie' => [$numSerie, \PDO::PARAM_STR]]
        );

        // Supprime le véhicule
        return $this->conn->executeQuery(
            "DELETE FROM Vehicule WHERE NumSerie = :numSerie",
            [':numSerie' => [$numSerie, \PDO::PARAM_STR]]
        );
    }

    public function getVehiculesWithFilters( ?string $dateDebut, ?string $dateFin, ?string $boiteFiltre, ?string $energieFiltre, ?float $prixMin, ?float $prixMax)
    {
        $queryParams = [];
        // Utilisation d'alias 'v' pour la table Vehicule
        $sql = "SELECT * FROM Vehicule v WHERE 1=1";

        // 1. Filtre Disponibilité (Dates)
        if (!empty($dateDebut) && !empty($dateFin)) {
            $sql .= " AND v.NumSerie NOT IN (
                SELECT IdVehicule 
                FROM Contrat 
                WHERE NOT (DateFin < :date_depart OR DateDebut > :date_fin)
                AND Statut <> 'Annulé'
            )";
            $queryParams[':date_depart'] = [$dateDebut, \PDO::PARAM_STR];
            $queryParams[':date_fin'] = [$dateFin, \PDO::PARAM_STR];
        }

        // 2. Filtre Type de Boîte
        if (!empty($boiteFiltre)) {
            $sql .= " AND v.Boite = :boite";
            $queryParams[':boite'] = [$boiteFiltre, \PDO::PARAM_STR];
        }

        // 3. Filtre Énergie
        if (!empty($energieFiltre)) {
            $sql .= " AND v.Energie = :energie";
            $queryParams[':energie'] = [$energieFiltre, \PDO::PARAM_STR];
        }

        // 4. Filtre Prix Minimum
        if (!empty($prixMin)) {
            $sql .= " AND v.Prix >= :prixMin";
            $queryParams[':prixMin'] = [$prixMin, \PDO::PARAM_STR]; // Ou PARAM_INT/PARAM_STR selon votre BDD
        }

        // 5. Filtre Prix Maximum
        if (!empty($prixMax)) {
            $sql .= " AND v.Prix <= :prixMax";
            $queryParams[':prixMax'] = [$prixMax, \PDO::PARAM_STR];
        }

        // Exécution de la requête
        $this->conn->executeQuery($sql, $queryParams);
        return $this->conn->getResults();
    }
}
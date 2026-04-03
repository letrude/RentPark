<?php
namespace App;

use App\VehiculeGateway;
use App\Middleware\Response;

class VehiculeModel
{
    private $gateway;

    public function __construct(VehiculeGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function getOne(string $numSerie)
    {
        $result = $this->gateway->findByNumSerie($numSerie);
        if (empty($result)) {
            throw new \Exception("Véhicule $numSerie non trouvé");
        }
        return $result[0];
    }

    public function createVehicule(array $data)
    {
        if (empty($data['NumSerie'])) {
            Response::error("Le numéro de série est obligatoire.");
            exit;
        }
        return $this->gateway->create($data);
    }

    public function updateVehicule(string $numSerie, array $data)
    {
        $existing = $this->gateway->findByNumSerie($numSerie);
        if (empty($existing)) {
            throw new \Exception("Véhicule introuvable.");
        }

        // Logique ici : quels champs sont autorisés
        $allowed = [
            'Prix', 'Energie', 'Boite', 'Etat',
            'NbPlaces', 'Categorie', 'Transmission',
            'Puissance', 'Couleur', 'ImagePath',
            'DateAchat', 'DateExpirationControleTech', 'DateDernierControleTech'
        ];

        $filtered = array_intersect_key($data, array_flip($allowed));

        if (empty($filtered)) {
            throw new \Exception("Aucun champ valide à mettre à jour.");
        }

        return $this->gateway->update($numSerie, $filtered);
    }

    public function getVehiculesWithFilters( ?string $dateDebut, ?string $dateFin, ?string $boiteFiltre, ?string $energieFiltre, ?float $prixMin, ?float $prixMax)
    {
        return $this->gateway->getVehiculesWithFilters( $dateDebut,  $dateFin, $boiteFiltre, $energieFiltre, $prixMin, $prixMax);
    }

    public function getAll(?string $nom) { return $this->gateway->findAll($nom); }
    public function delete(string $numSerie) { return $this->gateway->delete($numSerie); }

 
}
<?php
namespace App;

use App\ContratGateway;
use App\Middleware\Response;

class ContratModel
{
    private $gateway;

    public function __construct(ContratGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function getAll()
    {
        return $this->gateway->findAll();
    }

    public function getOne(int $id)
    {
        $result = $this->gateway->findById($id);
        if (empty($result)) {
            throw new \Exception("Contrat $id introuvable.");
        }
        return $result[0];
    }

    public function createContrat(array $data)
    {
        if (empty($data['DateDebut']) || empty($data['DateFin'])) {
            throw new \Exception("Les champs DateDebut et DateFin sont obligatoires.");
        }
        return $this->gateway->create($data);
    }

    public function updateContrat(int $id, array $data)
    {
        $existing = $this->gateway->findById($id);
        if (empty($existing)) {
            throw new \Exception("Contrat introuvable.");
        }

        $allowed = [
            'DateDebut',
            'DateFin',
            'Statut',
            'IdClient',
            'EtatAvant',
            'EtatApres',
            'IdVehicule',
            'Marque',
            'NomModele',
            'AnneeModele'
        ];

        $filtered = array_intersect_key($data, array_flip($allowed));

        if (empty($filtered)) {
            throw new \Exception("Aucun champ valide à mettre à jour.");
        }

        return $this->gateway->update($id, $filtered);
    }

    public function updateDateFin(int $id, string $dateFin)
    {
        $contrat = $this->getOne($id);

        if ($contrat['Statut'] === 'Terminé') {
            throw new \Exception("Impossible de modifier la date de fin d'un contrat terminé.");
        }

        return $this->gateway->update($id, ['DateFin' => $dateFin]);
    }

    public function updateStatut(int $id, string $statut)
    {
        $this->getOne($id);
        return $this->gateway->update($id, ['Statut' => $statut]);
    }

    public function delete(int $id)
    {
        $existing = $this->gateway->findById($id);
        if (empty($existing)) {
            throw new \Exception("Contrat non trouvé.");
        }
        return $this->gateway->delete($id);
    }
}
<?php
namespace App;

use App\ClientGateway;
use App\Middleware\Response;

class ClientModel
{
    private $gateway;

    public function __construct(ClientGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function getOne(string $IdClient)
{
    $result = $this->gateway->findByID($IdClient);
    if (empty($result)) {
        throw new \Exception("Client n°$IdClient non trouvé");
    }
    return $result[0];
}

    public function createClient(array $data)
    {
        // Validation des champs obligatoires (sans IdClient car c'est AUTO_INCREMENT)
        $required = ['Nom', 'Prenom', 'DateNaiss', 'Nationalite', 'NumTel', 'Email', 'NumPermis'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \Exception("Le champ '$field' est obligatoire.");
            }
        }
        
        // Commentaire peut être vide
        if (!isset($data['Commentaire'])) {
            $data['Commentaire'] = null;
        }
        
        // On retourne l'ID du client créé
        return $this->gateway->create($data);
    }

    public function updateClient(string $IdClient, array $data)
{
    $existing = $this->gateway->findById($IdClient);
    if (empty($existing)) {
        throw new \Exception("Client introuvable.");
    }

    // Logique ici : quels champs sont autorisés
    $allowed = [
        'Nom', 'Prenom', 'Email', 'NumTel',
        'NumPermis', 'DateNaiss', 'Nationalite',
    ];

    $filtered = array_intersect_key($data, array_flip($allowed));

    if (empty($filtered)) {
        throw new \Exception("Aucun champ valide à mettre à jour.");
    }

    return $this->gateway->update($IdClient, $filtered);
}

    public function getAll() { return $this->gateway->findAll(); }

 
}
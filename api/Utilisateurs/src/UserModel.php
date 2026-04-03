<?php
namespace App;

use App\UserGateway;
use App\Middleware\Response;

class UserModel
{
    private $gateway;

    public function __construct(UserGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function getAll(?string $nom = null) 
    { 
        return $this->gateway->findAll($nom); 
    }

    public function getOne(string $id)
    {
        $result = $this->gateway->findById($id);
        if (empty($result)) {
            throw new \Exception("Utilisateur n°$id non trouvé");
        }
        return $result[0];
    }

    public function findUserByUsername(string $username)
    {
        $result = $this->gateway->findByUsername($username);
        return !empty($result) ? $result[0] : null;
    }

    public function create(array $data)
    {
        if (empty($data['username']) || empty($data['password'])) {
            throw new \Exception("Le nom d'utilisateur et le mot de passe sont obligatoires.");
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        return $this->gateway->create($data);
    }

    public function update(string $id, array $data)
    {
        $existing = $this->gateway->findById($id);
        if (empty($existing)) {
            throw new \Exception("Utilisateur introuvable.");
        }

        $allowed = ['username', 'password', 'role'];
        $filtered = array_intersect_key($data, array_flip($allowed));

        if (empty($filtered)) {
            throw new \Exception("Aucun champ valide à mettre à jour.");
        }

        if (isset($filtered['password'])) {
            $filtered['password'] = password_hash($filtered['password'], PASSWORD_DEFAULT);
        }

        return $this->gateway->update($id, $filtered);
    }

    public function delete(string $id)
    {
        $existing = $this->gateway->findById($id);
        if (empty($existing)) {
            throw new \Exception("Utilisateur introuvable.");
        }
        return $this->gateway->delete($id);
    }
}
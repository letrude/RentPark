<?php
namespace App;

use App\RappelGateway;
use App\Middleware\Response;

class RappelModel
{
    private $gateway;

    public function __construct(RappelGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function getAll()
    {
        $result = $this->gateway->findAll();
        if (empty($result)) {
            throw new \Exception("Aucun rappel trouvé");
        }
        return $result;
    }

    public function createRappel(array $data)
    {
         if (empty($data['Titre']) || empty($data['Description']) || empty($data['Date'])) {
            Response::error("Les champs Titre, Description et Date sont obligatoires.");
            exit;
        }
        return $this->gateway->create($data);
    }
}


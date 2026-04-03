<?php
namespace App;

use App\PlanningGateway;
use App\Middleware\Response;

class PlanningModel
{
    private $gateway;

    public function __construct(PlanningGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function getPlanningMensuel()
    {
        $result = $this->gateway->getPlanningMensuel();
        if (empty($result)) {
            throw new \Exception("Aucun planning trouvé");
        }
        return $result;
    }
}


  
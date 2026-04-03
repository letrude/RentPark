<?php

namespace App;
use App\Hateoas;
class ClientLinks
{
    public static function build(string $IdClient, string $role): array
    {
        $links = [
            "self" => Hateoas::link("/clients/$IdClient", "GET")
        ];

        if (!in_array($role, ['admin','employe'])) {
            $links["update"] = Hateoas::link("/clients/$IdClient", "PUT");
        }

        return $links;
    }
}
<?php
namespace App;
class Hateoas
{
    public static function link(string $href, string $method): array
    {
        return [
            "href" => $href,
            "method" => $method
        ];
    }
}
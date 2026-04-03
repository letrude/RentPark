<?php

use App\Config\Connection;

return function() {
    // L'hôte est "db" car c'est le nom du service dans le docker-compose
    $dsn = 'mysql:host=rentpark-db-service;port=3306;dbname=dbaltixier1;charset=utf8';
    //$dsn = 'mysql:host=127.0.0.1;port=3307;dbname=dbaltixier1;charset=utf8';
    $user = 'altixier1'; 
    $pass = 'achanger'; // Le mot de passe défini dans le docker-compose

    return new \App\Config\Connection($dsn, $user, $pass);
};

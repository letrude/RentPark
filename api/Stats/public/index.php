<?php
require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;

$app = AppFactory::create();

// Configuration du chemin de base pour l'IUT
$basePath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
$app->setBasePath($basePath);

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware(); // <-- INDISPENSABLE pour que /ping fonctionne
$app->addErrorMiddleware(true, true, true);

// Chargement des routes
$routes = require __DIR__ . '/../routes.php';
$routes($app);

$app->run();

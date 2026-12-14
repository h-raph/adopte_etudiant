<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\UserController;

require_once __DIR__ . '/../vendor/autoload.php';
// Fonctions (pas de classes) : l'autoload PSR-4 ne les charge pas
require_once __DIR__ . '/../src/Helpers/functions.php';
require_once __DIR__ . '/../src/Helpers/auth.php';

session_start();

$url = $_GET['url'] ?? 'accueil';

match ($url) {
    'accueil' => (new HomeController())->index(),

    'connexion' => (new UserController())->connexion(),
    'connexion-verif' => (new UserController())->connexionVerif(),
    'inscription' => (new UserController())->inscription(),
    'inscription-store' => (new UserController())->inscriptionStore(),
    'deconnexion' => (new UserController())->deconnexion(),

    default => (new HomeController())->notFound(),
};

<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\StudentController;
use App\Controllers\UserController;

// Charge les classes (PSR-4) et les fichiers de fonctions listés dans composer.json ("files")
require_once __DIR__ . '/../vendor/autoload.php';

session_start();

$url = $_GET['url'] ?? 'accueil';

match ($url) {
    'accueil' => (new HomeController())->index(),

    'connexion' => (new UserController())->connexion(),
    'connexion-verif' => (new UserController())->connexionVerif(),
    'inscription' => (new UserController())->inscription(),
    'inscription-store' => (new UserController())->inscriptionStore(),
    'deconnexion' => (new UserController())->deconnexion(),

    'etudiants' => (new StudentController())->index(),
    'swipe' => (new StudentController())->swipe(),
    'recommencer' => (new StudentController())->recommencer(),

    default => (new HomeController())->notFound(),
};

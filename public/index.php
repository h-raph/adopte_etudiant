<?php

declare(strict_types=1);

use App\Controllers\EntrepriseController;
use App\Controllers\HomeController;
use App\Controllers\MessageController;
use App\Controllers\ProfilController;
use App\Controllers\QuizController;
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
    'inscription-compte' => (new UserController())->inscriptionCompte(),
    'inscription-profil' => (new UserController())->inscriptionProfil(),
    'inscription-store' => (new UserController())->inscriptionStore(),
    'mon-profil' => (new ProfilController())->index(),
    'profil-enregistrer' => (new ProfilController())->enregistrer(),
    'profil-image' => (new ProfilController())->modifierImage(),
    'experience-enregistrer' => (new ProfilController())->enregistrerExperience(),
    'experience-supprimer' => (new ProfilController())->supprimerExperience(),
    'projet-ajouter' => (new ProfilController())->ajouterProjet(),
    'projet-supprimer' => (new ProfilController())->supprimerProjet(),
    'deconnexion' => (new UserController())->deconnexion(),

    'etudiants' => (new StudentController())->index(),
    'profil' => (new StudentController())->profil(),
    'swipe' => (new StudentController())->swipe(),
    'recommencer' => (new StudentController())->recommencer(),
    'dislike-retirer' => (new StudentController())->retirerDislike(),

    'entreprise' => (new EntrepriseController())->profil(),
    'quiz' => (new QuizController())->index(),
    'quiz-repondre' => (new QuizController())->repondre(),
    'quiz-resultats' => (new QuizController())->resultats(),
    'quiz-recommencer' => (new QuizController())->recommencer(),

    'messages' => (new MessageController())->index(),
    'message-envoyer' => (new MessageController())->envoyer(),
    'message-favori' => (new MessageController())->favori(),
    'message-partager' => (new MessageController())->partager(),

    default => (new HomeController())->notFound(),
};

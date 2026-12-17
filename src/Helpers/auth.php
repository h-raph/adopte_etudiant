<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\DemandeVerificationRepository;
use App\Models\StudentRepository;
use App\Models\User;

/** Enregistre l'utilisateur en session après une connexion ou une inscription réussie. */
function connecter(User $user): void
{
    // Nouvel identifiant de session : évite la fixation de session
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => $user->getId(),
        'nom' => $user->getNom(),
        'prenom' => $user->getPrenom(),
        'pseudo' => $user->getPseudo(),
        'email' => $user->getEmail(),
        'role' => $user->getRole(),
    ];
}

function deconnecter(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function estConnecte(): bool
{
    return isset($_SESSION['user']['id']);
}

/** Renvoie ['id', 'nom', 'prenom', 'pseudo', 'email', 'role'] ou null si personne n'est connecté. */
function utilisateurConnecte(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Photo de l'étudiant connecté, lue en base pour être toujours à jour (les entreprises n'en ont pas). */
function photoConnecte(): ?string
{
    $user = utilisateurConnecte();

    if ($user === null || $user['role'] !== User::ROLE_ETUDIANT) {
        return null;
    }

    return (new StudentRepository())->findByUserId($user['id'])?->getPhoto();
}

/** À appeler en haut d'une action réservée aux utilisateurs connectés. */
function exigerConnexion(): void
{
    if (!estConnecte()) {
        flash('Vous devez être connecté pour accéder à cette page.');
        redirect('?url=connexion');
    }
}

/** Pour les pages réservées à un type de compte : exigerRole('entreprise') */
function exigerRole(string $role): void
{
    exigerConnexion();

    if (($_SESSION['user']['role'] ?? null) !== $role) {
        http_response_code(403);
        flash("Cette page n'est pas accessible avec votre type de compte.");
        redirect('?url=accueil');
    }
}

function estAdmin(): bool
{
    return ($_SESSION['user']['role'] ?? null) === User::ROLE_ADMIN;
}

function nombreDemandes(): int
{
    static $nombre = null;

    if (!estAdmin()) {
        return 0;
    }

    $nombre ??= (new DemandeVerificationRepository())->countEnAttente();

    return $nombre;
}

function pastilleDemandes(): string
{
    $nombre = nombreDemandes();

    if ($nombre === 0) {
        return '';
    }

    return '<span class="pastille" aria-label="' . $nombre . ' demande(s) en attente">' . ($nombre > 9 ? '9+' : $nombre) . '</span>';
}

/** À appeler sur les pages connexion / inscription : inutile d'y aller si on est déjà connecté. */
function exigerInvite(): void
{
    if (estConnecte()) {
        redirect('?url=accueil');
    }
}

/** Message affiché une seule fois sur la page suivante. */
function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }

    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $message;
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Models\UserRepository;

use function App\Helpers\connecter;
use function App\Helpers\deconnecter;
use function App\Helpers\exigerInvite;
use function App\Helpers\flash;
use function App\Helpers\redirect;
use function App\Helpers\render;

class UserController
{
    private const MDP_LONGUEUR_MIN = 8;

    private UserRepository $repository;

    public function __construct()
    {
        $this->repository = new UserRepository();
    }

    /* ---------- Connexion ---------- */

    public function connexion(): void
    {
        exigerInvite();
        render(
            'users/connexion',
            [
                'titre' => 'Connexion'
            ]
        );
    }

    public function connexionVerif(): void
    {
        exigerInvite();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?url=connexion');
        }

        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['password'] ?? '';

        $user = $email !== '' ? $this->repository->findByEmail($email) : null;

        // Même message que l'email soit inconnu ou le mot de passe faux :
        // on ne révèle pas quels emails ont un compte.
        if ($user === null || !password_verify($motDePasse, $user->getMotDePasse())) {
            render('users/connexion', [
                'titre' => 'Connexion',
                'erreur' => 'Email ou mot de passe incorrect.',
                'email' => $email,
            ]);
            return;
        }

        // Si l'algorithme de hash par défaut a évolué, on met le hash à jour
        if (password_needs_rehash($user->getMotDePasse(), PASSWORD_DEFAULT)) {
            $this->repository->updateMotDePasse($user->getId(), password_hash($motDePasse, PASSWORD_DEFAULT));
        }

        connecter($user);
        flash('Bienvenue ' . $user->getNom() . ' !');
        redirect('?url=accueil');
    }

    /* ---------- Inscription ---------- */

    public function inscription(): void
    {
        exigerInvite();
        render('users/inscription', ['titre' => 'Créer un compte']);
    }

    public function inscriptionStore(): void
    {
        exigerInvite();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?url=inscription');
        }

        $saisie = [
            'nom' => trim($_POST['nom'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
        ];
        $motDePasse = $_POST['password'] ?? '';
        $confirmation = $_POST['password_confirmation'] ?? '';

        $erreurs = $this->validerInscription($saisie, $motDePasse, $confirmation);

        if ($erreurs !== []) {
            render('users/inscription', [
                'titre' => 'Créer un compte',
                'erreurs' => $erreurs,
                'saisie' => $saisie,
            ]);
            return;
        }

        $user = (new User())
            ->setNom($saisie['nom'])
            ->setEmail($saisie['email'])
            ->setMotDePasse(password_hash($motDePasse, PASSWORD_DEFAULT));

        $this->repository->insert($user);

        // On connecte directement le nouvel utilisateur
        connecter($user);
        flash('Votre compte a bien été créé. Bienvenue ' . $user->getNom() . ' !');
        redirect('?url=accueil');
    }

    /* ---------- Déconnexion ---------- */

    public function deconnexion(): void
    {
        // POST uniquement : un simple lien (ou une image piégée) ne doit pas pouvoir déconnecter
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            deconnecter();
            session_start();
            flash('Vous êtes déconnecté.');
        }

        redirect('?url=connexion');
    }

    /** @return string[] la liste des erreurs (vide si tout est bon) */
    private function validerInscription(array $saisie, string $motDePasse, string $confirmation): array
    {
        $erreurs = [];

        if ($saisie['nom'] === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($saisie['nom']) > 100) {
            $erreurs[] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse email n'est pas valide.";
        } elseif (mb_strlen($saisie['email']) > 150) {
            $erreurs[] = "L'adresse email ne doit pas dépasser 150 caractères.";
        } elseif ($this->repository->emailExiste($saisie['email'])) {
            $erreurs[] = 'Un compte existe déjà avec cette adresse email.';
        }

        if (mb_strlen($motDePasse) < self::MDP_LONGUEUR_MIN) {
            $erreurs[] = 'Le mot de passe doit contenir au moins ' . self::MDP_LONGUEUR_MIN . ' caractères.';
        } elseif ($motDePasse !== $confirmation) {
            $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
        }

        return $erreurs;
    }
}

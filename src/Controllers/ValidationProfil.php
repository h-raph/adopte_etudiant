<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Models\UserRepository;
use DateTime;

/** Vérifications communes à l'inscription et à la modification du profil. */
trait ValidationProfil
{
    /**
     * @param int $userId compte en cours de modification (0 à l'inscription)
     * @return string[]
     */
    private function validerCompte(array $saisie, int $userId = 0): array
    {
        $erreurs = [];
        $users = new UserRepository();

        foreach (['prenom' => 'Le prénom', 'nom' => 'Le nom'] as $champ => $libelle) {
            if ($saisie[$champ] === '') {
                $erreurs[] = "$libelle est obligatoire.";
            } elseif (mb_strlen($saisie[$champ]) > 100) {
                $erreurs[] = "$libelle ne doit pas dépasser 100 caractères.";
            }
        }

        if ($saisie['pseudo'] === '') {
            $erreurs[] = 'Le pseudo est obligatoire.';
        } elseif (mb_strlen($saisie['pseudo']) > 100) {
            $erreurs[] = 'Le pseudo ne doit pas dépasser 100 caractères.';
        } elseif ($users->pseudoExiste($saisie['pseudo'], $userId)) {
            $erreurs[] = 'Ce pseudo est déjà pris.';
        }

        if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse email n'est pas valide.";
        } elseif (mb_strlen($saisie['email']) > 150) {
            $erreurs[] = "L'adresse email ne doit pas dépasser 150 caractères.";
        } elseif ($users->emailExiste($saisie['email'], $userId)) {
            $erreurs[] = 'Un compte existe déjà avec cette adresse email.';
        }

        return $erreurs;
    }

    private function lireRecherche(): string
    {
        $choix = (array) ($_POST['recherche_choix'] ?? []);
        $stage = in_array('Stage', $choix, true);
        $alternance = in_array('Alternance', $choix, true);

        return match (true) {
            $stage && $alternance => 'Stage ou alternance',
            $stage => 'Stage',
            $alternance => 'Alternance',
            default => '',
        };
    }

    /**
     * L'email doit correspondre au type de compte : une adresse de l'école
     * pour un étudiant, n'importe quelle autre pour une entreprise.
     * @return string[]
     */
    private function validerEmailRole(string $email, string $role): array
    {
        $emailEtudiant = User::estEmailEtudiant($email);

        if ($role === User::ROLE_ETUDIANT && !$emailEtudiant) {
            return ['Un compte étudiant doit utiliser une adresse email ' . User::DOMAINE_ETUDIANT . '.'];
        }

        if ($role === User::ROLE_ENTREPRISE && $emailEtudiant) {
            return ['Les adresses email ' . User::DOMAINE_ETUDIANT . ' sont réservées aux comptes étudiants.'];
        }

        return [];
    }

    /** @return string[] */
    private function validerEtudiant(array $saisie): array
    {
        $erreurs = [];

        $date = DateTime::createFromFormat('!Y-m-d', $saisie['date_naissance']);
        if ($date === false || $date->format('Y-m-d') !== $saisie['date_naissance']) {
            $erreurs[] = "La date de naissance n'est pas valide.";
        } elseif ($date >= new DateTime('today')) {
            $erreurs[] = 'La date de naissance doit être dans le passé.';
        }

        if (!in_array($saisie['formation'], UserController::FORMATIONS, true)) {
            $erreurs[] = 'Choisissez votre formation.';
        }

        if ($saisie['code_postal'] !== '' && !preg_match('/^\d{5}$/', $saisie['code_postal'])) {
            $erreurs[] = 'Le code postal doit contenir 5 chiffres.';
        } elseif ($saisie['ville'] === '') {
            $erreurs[] = $saisie['code_postal'] === '' ? 'Le code postal est obligatoire.' : 'Ce code postal est introuvable.';
        }

        if (!array_key_exists((int) $saisie['niveau'], UserController::NIVEAUX) || !ctype_digit((string) $saisie['niveau'])) {
            $erreurs[] = 'Choisissez votre niveau.';
        }

        foreach (['marketing' => 'marketing', 'design' => 'design', 'developpement' => 'développement'] as $champ => $libelle) {
            if (!ctype_digit((string) $saisie[$champ]) || !array_key_exists((int) $saisie[$champ], UserController::CAPACITES)) {
                $erreurs[] = "Indiquez votre niveau en $libelle.";
            }
        }

        if (!in_array($saisie['recherche'], UserController::RECHERCHES, true)) {
            $erreurs[] = 'Indiquez ce que vous recherchez.';
        }

        return $erreurs;
    }

    /** @return string[] */
    private function validerAdresse(array $saisie): array
    {
        if ($saisie['adresse'] === '') {
            return ["L'adresse est obligatoire."];
        }

        return mb_strlen($saisie['adresse']) > 255 ? ["L'adresse ne doit pas dépasser 255 caractères."] : [];
    }

    /** http(s) uniquement : un lien « javascript: » serait exécuté chez le visiteur */
    private function lienValide(string $lien): bool
    {
        return filter_var($lien, FILTER_VALIDATE_URL) !== false
            && preg_match('#^https?://#i', $lien) === 1
            && mb_strlen($lien) <= 255;
    }

    /** @return string[] */
    private function validerSite(array $saisie): array
    {
        return $saisie['siteinternet'] === '' || $this->lienValide($saisie['siteinternet'])
            ? []
            : ["Le lien du site internet n'est pas valide (exemple : https://mon-entreprise.fr)."];
    }

    /**
     * Facultatif, mais uniquement une adresse http(s) de linkedin.com :
     * le lien ne doit pas pouvoir envoyer le visiteur ailleurs.
     * @return string[]
     */
    private function validerLinkedin(array $saisie): array
    {
        if ($saisie['linkedin'] === '') {
            return [];
        }

        $valide = $this->lienValide($saisie['linkedin'])
            && preg_match('#^https?://([a-z0-9-]+\.)?linkedin\.com/.#i', $saisie['linkedin']);

        return $valide ? [] : ["Le lien LinkedIn n'est pas valide (exemple : https://www.linkedin.com/company/mon-entreprise)."];
    }

    /** @return string[] */
    private function validerDescription(array $saisie): array
    {
        return $saisie['description'] === '' ? ['La description est obligatoire.'] : [];
    }
}

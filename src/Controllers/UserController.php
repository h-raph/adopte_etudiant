<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Database;
use App\Models\Entreprise;
use App\Models\EntrepriseRepository;
use App\Models\Localisation;
use App\Models\Student;
use App\Models\StudentRepository;
use App\Models\User;
use App\Models\UserRepository;
use Throwable;

use function App\Helpers\connecter;
use function App\Helpers\deconnecter;
use function App\Helpers\exigerInvite;
use function App\Helpers\flash;
use function App\Helpers\formaterNom;
use function App\Helpers\formaterPrenom;
use function App\Helpers\redirect;
use function App\Helpers\render;

class UserController
{
    use ValidationProfil;

    private const MDP_LONGUEUR_MIN = 8;

    // Choix proposés dans le formulaire d'inscription étudiant
    public const FORMATIONS = ['Développement IA et Data', 'Design Création Numérique', 'Marketing Digital'];
    public const RECHERCHES = ['Stage', 'Alternance', 'Stage ou alternance'];
    public const NIVEAUX = [1 => 'B1', 2 => 'B2', 3 => 'B3', 4 => 'M1', 5 => 'M2'];
    public const CAPACITES = [
        0 => 'Pas du tout au niveau',
        1 => 'Pas suffisamment au niveau',
        2 => 'Au niveau attendu',
        3 => 'Au-dessus du niveau',
    ];

    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    /* ---------- Connexion ---------- */

    public function connexion(): void
    {
        exigerInvite();
        render('users/connexion', ['titre' => 'Connexion']);
    }

    public function connexionVerif(): void
    {
        exigerInvite();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?url=connexion');
        }

        $identifiant = trim($_POST['identifiant'] ?? '');
        $motDePasse = $_POST['password'] ?? '';

        $user = $identifiant !== '' ? $this->users->findByEmailOuPseudo($identifiant) : null;

        // Même message que le compte soit inconnu ou le mot de passe faux :
        // on ne révèle pas quels emails / pseudos existent.
        if ($user === null || !password_verify($motDePasse, $user->getMotDePasse())) {
            render('users/connexion', [
                'titre' => 'Connexion',
                'erreur' => 'Identifiant ou mot de passe incorrect.',
                'identifiant' => $identifiant,
            ]);
            return;
        }

        // Si l'algorithme de hash par défaut a évolué, on met le hash à jour
        if (password_needs_rehash($user->getMotDePasse(), PASSWORD_DEFAULT)) {
            $this->users->updateMotDePasse($user->getId(), password_hash($motDePasse, PASSWORD_DEFAULT));
        }

        connecter($user);
        flash('Bienvenue ' . $user->getPseudo() . ' !');
        redirect('?url=accueil');
    }

    /* ---------- Inscription ---------- */

    /** Page 1 : prénom, nom, pseudo et email. */
    public function inscription(): void
    {
        exigerInvite();
        $this->afficherInscription($_SESSION['inscription'] ?? []);
    }

    public function inscriptionCompte(): void
    {
        exigerInvite();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?url=inscription');
        }

        $compte = [
            'prenom' => formaterPrenom(trim($_POST['prenom'] ?? '')),
            'nom' => formaterNom(trim($_POST['nom'] ?? '')),
            'pseudo' => trim($_POST['pseudo'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
        ];

        $erreurs = $this->validerCompte($compte);

        if ($erreurs !== []) {
            $this->afficherInscription($compte, $erreurs);
            return;
        }

        $_SESSION['inscription'] = $compte;
        redirect('?url=inscription-profil');
    }

    public function inscriptionProfil(): void
    {
        exigerInvite();
        $this->afficherInscriptionProfil($this->compteEnAttente());
    }

    public function villeProche(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo Localisation::villeProche(trim($_GET['cp'] ?? '')) ?? '';
    }

    /** Envoi de la page 2 : crée le compte et son profil. */
    public function inscriptionStore(): void
    {
        exigerInvite();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?url=inscription');
        }

        $compte = $this->compteEnAttente();
        $role = User::rolePourEmail($compte['email']);

        // Le pseudo ou l'email a pu être pris entre les deux pages
        $erreurs = $this->validerCompte($compte);
        if ($erreurs !== []) {
            $this->afficherInscription($compte, $erreurs);
            return;
        }

        $saisie = $compte + [
            // Étudiant
            'date_naissance' => trim($_POST['date_naissance'] ?? ''),
            'code_postal' => trim($_POST['code_postal'] ?? ''),
            'formation' => trim($_POST['formation'] ?? ''),
            'niveau' => $_POST['niveau'] ?? '',
            'marketing' => $_POST['marketing'] ?? '',
            'design' => $_POST['design'] ?? '',
            'developpement' => $_POST['developpement'] ?? '',
            'recherche' => $this->lireRecherche(),
            'description' => trim($_POST['description'] ?? ''),
            // Entreprise
            'adresse' => trim($_POST['adresse'] ?? ''),
            // On accepte « 123 456 789 00012 » : on retire les espaces
            'siret' => str_replace(' ', '', $_POST['siret'] ?? ''),
        ];
        $saisie['ville'] = Localisation::villeProche($saisie['code_postal']) ?? '';
        $motDePasse = $_POST['password'] ?? '';
        $confirmation = $_POST['password_confirmation'] ?? '';

        $erreurs = $this->validerMotDePasse($motDePasse, $confirmation);

        if ($role === User::ROLE_ETUDIANT) {
            $erreurs = [...$erreurs, ...$this->validerEtudiant($saisie), ...$this->validerDescription($saisie)];
        } else {
            $erreurs = [...$erreurs, ...$this->validerEntreprise($saisie)];
        }

        if ($erreurs !== []) {
            $this->afficherInscriptionProfil($saisie, $erreurs);
            return;
        }

        $user = (new User())
            ->setRole($role)
            ->setPrenom($saisie['prenom'])
            ->setNom($saisie['nom'])
            ->setPseudo($saisie['pseudo'])
            ->setEmail($saisie['email'])
            ->setMotDePasse(password_hash($motDePasse, PASSWORD_DEFAULT));

        // Le compte et son profil sont créés ensemble : si l'un échoue, rien n'est enregistré
        $pdo = Database::getInstance()->getConnexion();
        $pdo->beginTransaction();

        try {
            $userId = $this->users->insert($user);

            if ($user->isEtudiant()) {
                $student = new Student();
                $student->setUserId($userId);
                $student->setDateNaissance($saisie['date_naissance']);
                $student->setVille($saisie['ville']);
                $student->setFormation($saisie['formation']);
                $student->setNiveau((int) $saisie['niveau']);
                $student->setMarketing((int) $saisie['marketing']);
                $student->setDesign((int) $saisie['design']);
                $student->setDeveloppement((int) $saisie['developpement']);
                $student->setRecherche($saisie['recherche']);
                $student->setDescription($saisie['description']);
                $student->setDisponible(true);

                (new StudentRepository())->insert($student);
            } else {
                $entreprise = (new Entreprise())
                    ->setUserId($userId)
                    ->setAdresse($saisie['adresse'])
                    ->setSiret($saisie['siret']);

                (new EntrepriseRepository())->insert($entreprise);
            }

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        unset($_SESSION['inscription']);

        // On connecte directement le nouvel utilisateur
        connecter($user);
        flash('Votre compte a bien été créé. Bienvenue ' . $user->getPseudo() . ' !');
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

    /* ---------- Outils ---------- */

    /** Les infos de la page 1, ou retour à cette page si elle n'a pas été remplie. */
    private function compteEnAttente(): array
    {
        return $_SESSION['inscription'] ?? redirect('?url=inscription');
    }

    private function afficherInscription(array $saisie = [], array $erreurs = []): void
    {
        render('users/inscription', [
            'titre' => 'Créer un compte',
            'saisie' => $saisie,
            'erreurs' => $erreurs,
        ]);
    }

    private function afficherInscriptionProfil(array $saisie, array $erreurs = []): void
    {
        render('users/inscription-profil', [
            'titre' => 'Créer un compte',
            'saisie' => $saisie,
            'erreurs' => $erreurs,
            'estEntreprise' => User::rolePourEmail($saisie['email']) === User::ROLE_ENTREPRISE,
            'niveaux' => self::NIVEAUX,
            'capacites' => self::CAPACITES,
            'recherches' => self::RECHERCHES,
            'formations' => self::FORMATIONS,
        ]);
    }

    /** @return string[] */
    private function validerMotDePasse(string $motDePasse, string $confirmation): array
    {
        if (mb_strlen($motDePasse) < self::MDP_LONGUEUR_MIN) {
            return ['Le mot de passe doit contenir au moins ' . self::MDP_LONGUEUR_MIN . ' caractères.'];
        }

        return $motDePasse === $confirmation ? [] : ['Les deux mots de passe ne correspondent pas.'];
    }

    /** @return string[] */
    private function validerEntreprise(array $saisie): array
    {
        $erreurs = $this->validerAdresse($saisie);

        if (!preg_match('/^\d{14}$/', $saisie['siret'])) {
            $erreurs[] = 'Le SIRET doit contenir exactement 14 chiffres.';
        } elseif ((new EntrepriseRepository())->siretExiste($saisie['siret'])) {
            $erreurs[] = 'Une entreprise est déjà inscrite avec ce SIRET.';
        }

        return $erreurs;
    }
}

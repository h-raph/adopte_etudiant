<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Database;
use App\Models\Entreprise;
use App\Models\EntrepriseRepository;
use App\Models\Experience;
use App\Models\ExperienceRepository;
use App\Models\Localisation;
use App\Models\Student;
use App\Models\StudentRepository;
use App\Models\User;
use App\Models\UserRepository;
use Throwable;

use function App\Helpers\connecter;
use function App\Helpers\deconnecter;
use function App\Helpers\enregistrerImage;
use function App\Helpers\erreurFichier;
use function App\Helpers\exigerConnexion;
use function App\Helpers\fichierEnvoye;
use function App\Helpers\flash;
use function App\Helpers\formaterNom;
use function App\Helpers\formaterPrenom;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\supprimerImage;
use function App\Helpers\utilisateurConnecte;

use const App\Helpers\IMAGE_BANNIERE;
use const App\Helpers\IMAGE_PHOTO;
use const App\Helpers\IMAGE_PROJET;
use const App\Helpers\TYPES_IMAGE;

/**
 * « Mon profil » : tout se modifie sur la même page.
 * Chaque formulaire revient sur ?url=mon-profil ; en cas d'erreur, la page est
 * réaffichée avec le formulaire concerné ouvert ($ouvert) et la saisie conservée.
 */
class ProfilController
{
    use ValidationProfil;

    private const ANNEE_MIN = 1970;

    private User $user;
    private Student|Entreprise $profil;
    private ?int $compteAdmin = null;

    public function __construct()
    {
        exigerConnexion();

        $id = utilisateurConnecte()['id'];
        $user = (new UserRepository())->findById($id);
        $cible = (int) ($_GET['compte'] ?? 0);

        if ($user !== null && $user->isAdmin() && $cible > 0 && $cible !== $id) {
            $user = (new UserRepository())->findById($cible);
            if ($user === null || $user->isAdmin()) {
                redirect('?url=admin');
            }
            $id = $cible;
            $this->compteAdmin = $cible;
        }

        $profil = $user?->isEntreprise()
            ? (new EntrepriseRepository())->findByUserId($id)
            : (new StudentRepository())->findByUserId($id);

        if ($user !== null && $user->isAdmin() && $profil === null) {
            redirect('?url=admin');
        }

        // Compte supprimé (ou base réimportée) alors que la session est encore ouverte
        if ($user === null || $profil === null) {
            deconnecter();
            session_start();
            flash('Votre compte est introuvable, reconnectez-vous.');
            redirect('?url=connexion');
        }

        $this->user = $user;
        $this->profil = $profil;
    }

    public function index(): void
    {
        $this->afficher();
    }

    /* ---------- Informations, biographie, compétences ---------- */

    public function enregistrer(): void
    {
        $this->exigerPost();

        if ($this->profil instanceof Entreprise) {
            $this->enregistrerEntreprise($this->profil);
            return;
        }

        match ($_POST['section'] ?? '') {
            'infos' => $this->enregistrerInfos($this->profil),
            'bio' => $this->enregistrerBio($this->profil),
            'competences' => $this->enregistrerCompetences($this->profil),
            default => redirect($this->urlProfil()),
        };
    }

    private function enregistrerInfos(Student $student): void
    {
        $saisie = $this->lire([
            'prenom', 'nom', 'pseudo', 'email', 'date_naissance', 'code_postal', 'formation',
            'niveau', 'marketing', 'design', 'developpement', 'portfolio',
        ]);
        $saisie['recherche'] = $this->lireRecherche();
        $saisie['prenom'] = formaterPrenom($saisie['prenom']);
        $saisie['nom'] = formaterNom($saisie['nom']);
        $saisie['ville'] = $saisie['code_postal'] === '' ? $student->getVille() : (Localisation::villeProche($saisie['code_postal']) ?? '');

        $erreurs = [
            ...$this->validerCompte($saisie, $this->user->getId()),
            ...$this->validerEmailRole($saisie['email'], $this->user->getRole()),
            ...$this->validerEtudiant($saisie),
        ];

        if ($saisie['portfolio'] !== '' && !$this->lienValide($saisie['portfolio'])) {
            $erreurs[] = "Le lien du portfolio n'est pas valide (exemple : https://mon-portfolio.fr).";
        }

        $erreurs = [...$erreurs, ...$this->validerImages(['photo' => 'Photo de profil', 'banniere' => 'Bannière'])];

        if ($erreurs !== []) {
            $this->afficher('form-infos', $saisie, $erreurs);
            return;
        }

        $student->setDateNaissance($saisie['date_naissance']);
        $student->setVille($saisie['ville']);
        $student->setFormation($saisie['formation']);
        $student->setNiveau((int) $saisie['niveau']);
        $student->setMarketing((int) $saisie['marketing']);
        $student->setDesign((int) $saisie['design']);
        $student->setDeveloppement((int) $saisie['developpement']);
        $student->setRecherche($saisie['recherche']);
        $student->setPortfolio($saisie['portfolio'] === '' ? null : $saisie['portfolio']);


        $anciennePhoto = $student->getPhoto();
        $ancienneBanniere = $student->getBanniere();
        $student->setPhoto($this->nouvelleImage('photo', 'img/etudiants', IMAGE_PHOTO, $anciennePhoto));
        $student->setBanniere($this->nouvelleImage('banniere', 'img/etudiants', IMAGE_BANNIERE, $ancienneBanniere));

        $this->enregistrerCompte($saisie, fn () => (new StudentRepository())->update($student));

        if ($anciennePhoto !== $student->getPhoto()) {
            supprimerImage($anciennePhoto, 'img/etudiants');
        }
        if ($ancienneBanniere !== $student->getBanniere()) {
            supprimerImage($ancienneBanniere, 'img/etudiants');
        }

        $this->terminer('Vos informations ont bien été modifiées.');
    }

    private function enregistrerBio(Student $student): void
    {
        $saisie = $this->lire(['description']);
        $erreurs = $this->validerDescription($saisie);

        if ($erreurs !== []) {
            $this->afficher('form-bio', $saisie, $erreurs);
            return;
        }

        $student->setDescription($saisie['description']);
        (new StudentRepository())->update($student);

        $this->terminer('Votre biographie a bien été modifiée.');
    }

    private function enregistrerCompetences(Student $student): void
    {
        $students = new StudentRepository();

        // On ne garde que des compétences qui existent vraiment
        $ids = array_values(array_intersect(
            array_keys($students->findSkills()),
            array_map('intval', (array) ($_POST['competences'] ?? []))
        ));

        $this->transaction(fn () => $students->updateCompetences($student->getId(), $ids));

        $this->terminer('Vos compétences ont bien été modifiées.');
    }

    private function enregistrerEntreprise(Entreprise $entreprise): void
    {
        $saisie = $this->lire(['prenom', 'nom', 'pseudo', 'email', 'adresse', 'siteinternet', 'linkedin']);
        $saisie['prenom'] = formaterPrenom($saisie['prenom']);
        $saisie['nom'] = formaterNom($saisie['nom']);
        $erreurs = [
            ...$this->validerCompte($saisie, $this->user->getId()),
            ...$this->validerEmailRole($saisie['email'], $this->user->getRole()),
            ...$this->validerAdresse($saisie),
            ...$this->validerSite($saisie),
            ...$this->validerLinkedin($saisie),
            ...$this->validerImages(['photo' => 'Photo de profil']),
        ];

        if ($erreurs !== []) {
            $this->afficher('form-infos', $saisie, $erreurs);
            return;
        }

        $anciennePhoto = $entreprise->getPhoto();
        $entreprise->setPhoto($this->nouvelleImage('photo', 'img/entreprises', IMAGE_PHOTO, $anciennePhoto));
        $entreprise->setAdresse($saisie['adresse']);
        $entreprise->setSiteinternet($saisie['siteinternet'] === '' ? null : $saisie['siteinternet']);
        $entreprise->setLinkedin($saisie['linkedin'] === '' ? null : $saisie['linkedin']);

        $this->enregistrerCompte($saisie, fn () => (new EntrepriseRepository())->update($entreprise));

        if ($anciennePhoto !== $entreprise->getPhoto()) {
            supprimerImage($anciennePhoto, 'img/entreprises');
        }

        $this->terminer('Vos informations ont bien été modifiées.');
    }

    /* ---------- Expériences ---------- */

    /** Ajoute une expérience, ou modifie celle dont l'id est envoyé. */
    public function enregistrerExperience(): void
    {
        $student = $this->exigerEtudiant();
        $id = (int) ($_POST['id'] ?? 0);

        $saisie = $this->lire(['poste', 'entreprise', 'debut_mois', 'debut_annee', 'fin_mois', 'fin_annee']);
        $saisie['en_cours'] = isset($_POST['en_cours']);

        $erreurs = [];
        foreach (['poste' => 'Le poste', 'entreprise' => "L'entreprise"] as $champ => $libelle) {
            if ($saisie[$champ] === '') {
                $erreurs[] = "$libelle est obligatoire.";
            } elseif (mb_strlen($saisie[$champ]) > 150) {
                $erreurs[] = "$libelle ne doit pas dépasser 150 caractères.";
            }
        }

        $debut = $this->dateMois($saisie['debut_mois'], $saisie['debut_annee']);
        $fin = $saisie['en_cours'] ? null : $this->dateMois($saisie['fin_mois'], $saisie['fin_annee']);

        if ($debut === null) {
            $erreurs[] = "La date de début n'est pas valide.";
        }
        if (!$saisie['en_cours'] && $fin === null) {
            $erreurs[] = "La date de fin n'est pas valide.";
        }
        if ($debut !== null && $fin !== null && $fin < $debut) {
            $erreurs[] = 'La date de fin doit être après la date de début.';
        }

        if ($erreurs !== []) {
            $this->afficher('form-experience-' . $id, $saisie, $erreurs);
            return;
        }

        $experience = new Experience();
        $experience->setStudentId($student->getId());
        $experience->setPoste($saisie['poste']);
        $experience->setEntreprise($saisie['entreprise']);
        $experience->setDateDebut($debut);
        $experience->setDateFin($fin);

        if ($id > 0) {
            $experience->setId($id);
            (new ExperienceRepository())->update($experience);
        } else {
            (new ExperienceRepository())->insert($experience);
        }

        $this->terminer($id > 0 ? "L'expérience a bien été modifiée." : "L'expérience a bien été ajoutée.");
    }

    public function enregistrerRecherche(): void
    {
        $student = $this->exigerEtudiant();
        $recherche = $_POST['recherche'] ?? '';

        if (in_array($recherche, ['Stage', 'Stage ou alternance', 'Alternance'], true)) {
            (new StudentRepository())->updateRecherche($student->getId(), $recherche);
        }

        $this->terminer('Votre recherche a bien été modifiée.');
    }

    public function enregistrerDisponible(): void
    {
        $student = $this->exigerEtudiant();
        $disponible = isset($_POST['disponible']);

        (new StudentRepository())->updateDisponible($student->getId(), $disponible);

        $this->terminer($disponible ? 'Votre profil est de nouveau visible.' : 'Votre profil est maintenant indisponible.');
    }

    public function supprimerExperience(): void
    {
        $student = $this->exigerEtudiant();
        (new ExperienceRepository())->delete((int) ($_POST['id'] ?? 0), $student->getId());

        $this->terminer("L'expérience a bien été supprimée.");
    }

    /* ---------- Projets ---------- */

    public function ajouterProjet(): void
    {
        $student = $this->exigerEtudiant();
        $erreurs = [];

        if (!fichierEnvoye('image')) {
            $erreurs[] = 'Choisissez une image.';
        } elseif (($erreur = erreurFichier('image', TYPES_IMAGE)) !== null) {
            $erreurs[] = $erreur;
        }

        if ($erreurs !== []) {
            $this->afficher('form-projet', [], $erreurs);
            return;
        }

        $image = enregistrerImage('image', 'img/projets', IMAGE_PROJET);
        supprimerImage($student->getProjet(), 'img/projets');
        (new StudentRepository())->updateProjet($student->getId(), $image);

        $this->terminer('Le projet a bien été ajouté.');
    }

    public function supprimerProjet(): void
    {
        $student = $this->exigerEtudiant();

        if ($student->getProjet() !== null) {
            supprimerImage($student->getProjet(), 'img/projets');
            (new StudentRepository())->updateProjet($student->getId(), null);
        }

        $this->terminer('Le projet a bien été supprimé.');
    }

    /* ---------- Outils ---------- */

    public function changerImage(): void
    {
        $this->exigerPost();

        $type = $_POST['type'] ?? '';
        $etudiant = $this->profil instanceof Student;

        if (!in_array($type, $etudiant ? ['photo', 'banniere'] : ['photo'], true) || !fichierEnvoye('image')) {
            redirect($this->urlProfil());
        }

        $erreur = erreurFichier('image', TYPES_IMAGE);
        if ($erreur !== null) {
            $this->terminer($erreur);
        }

        $dossier = $etudiant ? 'img/etudiants' : 'img/entreprises';
        $nom = enregistrerImage('image', $dossier, $type === 'photo' ? IMAGE_PHOTO : IMAGE_BANNIERE);

        if ($type === 'photo') {
            $ancienne = $this->profil->getPhoto();
            $this->profil->setPhoto($nom);
        } else {
            $ancienne = $this->profil->getBanniere();
            $this->profil->setBanniere($nom);
        }

        if ($etudiant) {
            (new StudentRepository())->update($this->profil);
        } else {
            (new EntrepriseRepository())->update($this->profil);
        }

        supprimerImage($ancienne, $dossier);

        $this->terminer($type === 'photo' ? 'Votre photo de profil a bien été modifiée.' : 'Votre bannière a bien été modifiée.');
    }

    private function validerImages(array $champs): array
    {
        $erreurs = [];
        foreach ($champs as $champ => $libelle) {
            if (fichierEnvoye($champ) && ($erreur = erreurFichier($champ, TYPES_IMAGE)) !== null) {
                $erreurs[] = $libelle . ' : ' . $erreur;
            }
        }

        return $erreurs;
    }

    private function nouvelleImage(string $champ, string $dossier, array $tailleMax, ?string $actuelle): ?string
    {
        if (fichierEnvoye($champ)) {
            return enregistrerImage($champ, $dossier, $tailleMax);
        }

        return isset($_POST[$champ . '_supprimer']) ? null : $actuelle;
    }

    private function urlProfil(): string
    {
        return '?url=mon-profil' . ($this->compteAdmin === null ? '' : '&compte=' . $this->compteAdmin);
    }

    private function exigerPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect($this->urlProfil());
        }

        // Au-delà de post_max_size, PHP jette tout le formulaire : $_POST arrive vide
        if ($_POST === [] && $_FILES === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $this->terminer('Le fichier est trop lourd (5 Mo maximum).');
        }
    }

    private function exigerEtudiant(): Student
    {
        $this->exigerPost();

        return $this->profil instanceof Student ? $this->profil : redirect($this->urlProfil());
    }

    private function terminer(string $message): never
    {
        flash($message);
        redirect($this->urlProfil());
    }

    /** @return array<string, string> les champs demandés, sans espaces autour */
    private function lire(array $champs): array
    {
        $saisie = [];
        foreach ($champs as $champ) {
            $valeur = $_POST[$champ] ?? '';
            $saisie[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        return $saisie;
    }

    /** « 9 » et « 2026 » → « 2026-09-01 », ou null si ce n'est pas une date possible */
    private function dateMois(string $mois, string $annee): ?string
    {
        if (
            !ctype_digit($mois) || !isset(Experience::MOIS[(int) $mois])
            || !ctype_digit($annee) || (int) $annee < self::ANNEE_MIN || (int) $annee > (int) date('Y') + 1
        ) {
            return null;
        }

        return sprintf('%04d-%02d-01', (int) $annee, (int) $mois);
    }

    /** Enregistre le compte et son profil ensemble, puis met à jour la session (pseudo du menu). */
    private function enregistrerCompte(array $saisie, callable $enregistrerProfil): void
    {
        $this->user->setPrenom($saisie['prenom'])
            ->setNom($saisie['nom'])
            ->setPseudo($saisie['pseudo'])
            ->setEmail($saisie['email']);

        $this->transaction(function () use ($enregistrerProfil): void {
            (new UserRepository())->update($this->user);
            $enregistrerProfil();
        });

        if ($this->compteAdmin === null) {
            connecter($this->user);
        }
    }

    private function transaction(callable $action): void
    {
        $pdo = Database::getInstance()->getConnexion();
        $pdo->beginTransaction();

        try {
            $action();
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * @param string $ouvert  id du formulaire à rouvrir (après une erreur)
     * @param array  $saisie  ce qui avait été saisi dans ce formulaire
     */
    private function afficher(string $ouvert = '', array $saisie = [], array $erreurs = []): void
    {
        $commun = [
            'titre' => $this->compteAdmin === null ? 'Mon profil' : $this->user->getPseudo(),
            'ouvert' => $ouvert,
            'saisieErreur' => $saisie,
            'erreurs' => $erreurs,
            'suffixeAdmin' => $this->compteAdmin === null ? '' : '&compte=' . $this->compteAdmin,
            'compteAdmin' => $this->compteAdmin === null ? null : $this->user,
            'masque' => $this->user->isMasque(),
        ];
        $compte = [
            'prenom' => $this->user->getPrenom(),
            'nom' => $this->user->getNom(),
            'pseudo' => $this->user->getPseudo(),
            'email' => $this->user->getEmail(),
        ];

        if ($this->profil instanceof Entreprise) {
            render('users/profil-entreprise', $commun + [
                'estMoi' => true,
                'user' => $this->user,
                'entreprise' => $this->profil,
                'infos' => $compte + [
                    'adresse' => $this->profil->getAdresse(),
                    'siteinternet' => $this->profil->getSiteinternet(),
                    'linkedin' => $this->profil->getLinkedin(),
                ],
            ]);
            return;
        }

        $student = $this->profil;
        $students = new StudentRepository();

        render('students/profil', $commun + [
            'estMoi' => true,
            'student' => $student,
            'competences' => $students->findCompetences($student->getId()),
            'experiences' => (new ExperienceRepository())->findByStudentId($student->getId()),
            'skills' => $students->findSkills(),
            'infos' => $compte + [
                'date_naissance' => $student->getDateNaissance(),
                'ville' => $student->getVille(),
                'formation' => $student->getFormation(),
                'niveau' => $student->getNiveau(),
                'marketing' => $student->getMarketing(),
                'design' => $student->getDesign(),
                'developpement' => $student->getDeveloppement(),
                'recherche' => $student->getRecherche(),
                'portfolio' => $student->getPortfolio(),
            ],
            'niveaux' => UserController::NIVEAUX,
            'capacites' => UserController::CAPACITES,
            'recherches' => UserController::RECHERCHES,
            'formations' => UserController::FORMATIONS,
        ]);
    }
}

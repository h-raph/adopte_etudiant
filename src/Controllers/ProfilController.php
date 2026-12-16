<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Database;
use App\Models\Entreprise;
use App\Models\EntrepriseRepository;
use App\Models\Experience;
use App\Models\ExperienceRepository;
use App\Models\ProjetRepository;
use App\Models\Student;
use App\Models\StudentRepository;
use App\Models\User;
use App\Models\UserRepository;
use Throwable;

use function App\Helpers\connecter;
use function App\Helpers\deconnecter;
use function App\Helpers\enregistrerFichier;
use function App\Helpers\erreurFichier;
use function App\Helpers\exigerConnexion;
use function App\Helpers\fichierEnvoye;
use function App\Helpers\flash;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\supprimerFichier;
use function App\Helpers\utilisateurConnecte;

use const App\Helpers\TYPES_IMAGE;
use const App\Helpers\TYPES_PDF;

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

    public function __construct()
    {
        exigerConnexion();

        $id = utilisateurConnecte()['id'];
        $user = (new UserRepository())->findById($id);
        $profil = $user?->isEtudiant()
            ? (new StudentRepository())->findByUserId($id)
            : (new EntrepriseRepository())->findByUserId($id);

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
            default => redirect('?url=mon-profil'),
        };
    }

    private function enregistrerInfos(Student $student): void
    {
        $saisie = $this->lire([
            'prenom', 'nom', 'pseudo', 'email', 'date_naissance', 'ville', 'formation',
            'niveau', 'marketing', 'design', 'developpement', 'recherche', 'portfolio',
        ]);
        $saisie['disponible'] = isset($_POST['disponible']);

        $erreurs = [
            ...$this->validerCompte($saisie, $this->user->getId()),
            ...$this->validerEmailRole($saisie['email'], $this->user->getRole()),
            ...$this->validerEtudiant($saisie),
        ];

        if ($saisie['portfolio'] !== '' && !$this->lienValide($saisie['portfolio'])) {
            $erreurs[] = "Le lien du portfolio n'est pas valide (exemple : https://mon-portfolio.fr).";
        }

        $nouveauCv = fichierEnvoye('cv');
        if ($nouveauCv && ($erreur = erreurFichier('cv', TYPES_PDF)) !== null) {
            $erreurs[] = 'CV : ' . $erreur;
        }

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
        $student->setDisponible($saisie['disponible']);
        $student->setPortfolio($saisie['portfolio'] === '' ? null : $saisie['portfolio']);

        $ancienCv = $student->getCv();
        if ($nouveauCv) {
            $student->setCv(enregistrerFichier('cv', TYPES_PDF, 'cv'));
        } elseif (isset($_POST['cv_supprimer'])) {
            $student->setCv(null);
        }

        $this->enregistrerCompte($saisie, fn () => (new StudentRepository())->update($student));

        if ($ancienCv !== $student->getCv()) {
            supprimerFichier($ancienCv, 'cv');
        }

        $this->terminer('Vos informations ont bien été modifiées.');
    }

    /** Photo de profil ou bannière : envoyée dès que le fichier est choisi (voir assets/js/profil.js). */
    public function modifierImage(): void
    {
        $student = $this->exigerEtudiant();
        $type = $_POST['type'] ?? '';

        if (!in_array($type, ['photo', 'banniere'], true)) {
            redirect('?url=mon-profil');
        }

        if (!fichierEnvoye('image')) {
            $this->terminer('Choisissez une image.');
        }
        if (($erreur = erreurFichier('image', TYPES_IMAGE)) !== null) {
            $this->terminer($erreur);
        }

        $dossier = $type . 's';
        $nouvelle = enregistrerFichier('image', TYPES_IMAGE, $dossier);

        if ($type === 'photo') {
            $ancienne = $student->getPhoto();
            $student->setPhoto($nouvelle);
        } else {
            $ancienne = $student->getBanniere();
            $student->setBanniere($nouvelle);
        }

        (new StudentRepository())->updateImages($student);
        supprimerFichier($ancienne, $dossier);

        $this->terminer($type === 'photo' ? 'Votre photo a bien été modifiée.' : 'Votre bannière a bien été modifiée.');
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
        $erreurs = [
            ...$this->validerCompte($saisie, $this->user->getId()),
            ...$this->validerEmailRole($saisie['email'], $this->user->getRole()),
            ...$this->validerAdresse($saisie),
            ...$this->validerSite($saisie),
            ...$this->validerLinkedin($saisie),
        ];

        if ($erreurs !== []) {
            $this->afficher('form-infos', $saisie, $erreurs);
            return;
        }

        $entreprise->setAdresse($saisie['adresse']);
        $entreprise->setSiteinternet($saisie['siteinternet'] === '' ? null : $saisie['siteinternet']);
        $entreprise->setLinkedin($saisie['linkedin'] === '' ? null : $saisie['linkedin']);

        $this->enregistrerCompte($saisie, fn () => (new EntrepriseRepository())->update($entreprise));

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
        $saisie = $this->lire(['titre']);
        $erreurs = [];

        if ($saisie['titre'] === '') {
            $erreurs[] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($saisie['titre']) > 150) {
            $erreurs[] = 'Le titre ne doit pas dépasser 150 caractères.';
        }

        if (!fichierEnvoye('image')) {
            $erreurs[] = 'Choisissez une image.';
        } elseif (($erreur = erreurFichier('image', TYPES_IMAGE)) !== null) {
            $erreurs[] = $erreur;
        }

        if ($erreurs !== []) {
            $this->afficher('form-projet', $saisie, $erreurs);
            return;
        }

        $image = enregistrerFichier('image', TYPES_IMAGE, 'projets');
        (new ProjetRepository())->insert($student->getId(), $saisie['titre'], $image);

        $this->terminer('Le projet a bien été ajouté.');
    }

    public function supprimerProjet(): void
    {
        $student = $this->exigerEtudiant();
        $projets = new ProjetRepository();
        $id = (int) ($_POST['id'] ?? 0);

        // On cherche dans SES projets : impossible de supprimer l'image de quelqu'un d'autre
        foreach ($projets->findByStudentId($student->getId()) as $projet) {
            if ((int) $projet['id'] === $id) {
                $projets->delete($id, $student->getId());
                supprimerFichier($projet['image'], 'projets');
            }
        }

        $this->terminer('Le projet a bien été supprimé.');
    }

    /* ---------- Outils ---------- */

    private function exigerPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?url=mon-profil');
        }

        // Au-delà de post_max_size, PHP jette tout le formulaire : $_POST arrive vide
        if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $this->terminer('Le fichier est trop lourd (5 Mo maximum).');
        }
    }

    private function exigerEtudiant(): Student
    {
        $this->exigerPost();

        return $this->profil instanceof Student ? $this->profil : redirect('?url=mon-profil');
    }

    private function terminer(string $message): never
    {
        flash($message);
        redirect('?url=mon-profil');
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

        connecter($this->user);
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
        $commun = ['titre' => 'Mon profil', 'ouvert' => $ouvert, 'saisieErreur' => $saisie, 'erreurs' => $erreurs];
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
            'projets' => (new ProjetRepository())->findByStudentId($student->getId()),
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
                'disponible' => $student->isDisponible(),
            ],
            'niveaux' => UserController::NIVEAUX,
            'capacites' => UserController::CAPACITES,
            'recherches' => UserController::RECHERCHES,
        ]);
    }
}

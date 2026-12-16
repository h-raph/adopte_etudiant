<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DislikeRepository;
use App\Models\Entreprise;
use App\Models\EntrepriseRepository;
use App\Models\ExperienceRepository;
use App\Models\FavoriteRepository;
use App\Models\ProjetRepository;
use App\Models\StudentRepository;
use App\Models\User;

use function App\Helpers\flash;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\utilisateurConnecte;

class StudentController
{
    public const ANNEES = [1 => 'Bac +1', 2 => 'Bac +2', 3 => 'Bac +3', 4 => 'Bac +4', 5 => 'Bac +5'];

    private StudentRepository $students;
    private EntrepriseRepository $entreprises;
    private FavoriteRepository $favoris;
    private DislikeRepository $dislikes;

    public function __construct()
    {
        $this->students = new StudentRepository();
        $this->entreprises = new EntrepriseRepository();
        $this->favoris = new FavoriteRepository();
        $this->dislikes = new DislikeRepository();
    }

    public function index(): void
    {
        $vue = ($_GET['vue'] ?? '') === 'grille' ? 'grille' : 'swipe';

        $entreprise = $this->entrepriseConnectee();
        $user = utilisateurConnecte();
        $dislikes = $user === null ? [] : $this->dislikes->findStudentIds($user['id']);
        $tous = $vue === 'grille' && $user !== null && ($_GET['tous'] ?? '') === '1';

        $exclus = $tous ? [] : $dislikes;

        if ($vue === 'swipe') {
            $exclus = [...$exclus, ...($_SESSION['profils_passes'] ?? [])];

            $moi = utilisateurConnecte() === null ? null : $this->students->findByUserId(utilisateurConnecte()['id']);
            if ($moi !== null) {
                $exclus[] = $moi->getId();
            }
        }

        $formations = $this->students->findFormations();
        $filtres = $this->recupFiltres($_GET, $formations);

        $students = $this->students->findAProposer(
            $vue === 'swipe' && $entreprise !== null ? $entreprise->getId() : 0,
            $filtres['niveau'],
            $filtres['formation'],
            $filtres['recherche'],
            $exclus
        );

        $favoris = $entreprise === null ? [] : $this->favoris->findStudentIdsEntreprise($entreprise->getId());
        $seulementFavoris = $vue === 'grille' && $entreprise !== null && ($_GET['favoris'] ?? '') === '1';

        if ($seulementFavoris) {
            $students = array_values(array_filter($students, fn ($student) => in_array($student->getId(), $favoris, true)));
        }

        $premier = (int) ($_GET['id'] ?? 0);
        if ($premier > 0) {
            usort($students, fn ($a, $b) => ($b->getId() === $premier) <=> ($a->getId() === $premier));
        }

        render('students/' . $vue, [
            'titre' => 'Profils',
            'students' => $students,
            'imagesProjets' => (new ProjetRepository())->findImagesPhares(),
            'filtres' => $filtres,
            'requete' => http_build_query($filtres),
            'annees' => self::ANNEES,
            'formations' => $formations,
            'recherches' => UserController::RECHERCHES,
            'peutFavori' => $entreprise !== null,
            'favoris' => $favoris,
            'seulementFavoris' => $seulementFavoris,
            'dislikes' => $dislikes,
            'tous' => $tous,
            'connecte' => $user !== null,
            'role' => utilisateurConnecte()['role'] ?? null,
        ]);
    }

    /** Page profil d'un étudiant : ?url=profil&id=… */
    public function profil(): void
    {
        $student = $this->students->findById((int) ($_GET['id'] ?? 0));

        if ($student !== null && $student->getUserId() === (utilisateurConnecte()['id'] ?? null)) {
            redirect('?url=mon-profil');
        }

        // Un étudiant indisponible n'apparaît pas dans les listes : sa page non plus
        if ($student === null || !$student->isDisponible()) {
            (new HomeController())->notFound();
            return;
        }

        render('students/profil', [
            'titre' => $student->getPseudo(),
            'student' => $student,
            'competences' => $this->students->findCompetences($student->getId()),
            'experiences' => (new ExperienceRepository())->findByStudentId($student->getId()),
            'projets' => (new ProjetRepository())->findByStudentId($student->getId()),
            'estMoi' => false,
            'role' => utilisateurConnecte()['role'] ?? null,
        ]);
    }

    public function swipe(): void
    {
        $entreprise = $this->entrepriseConnectee();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentId = (int) ($_POST['student_id'] ?? 0);

            if ($studentId > 0 && $this->students->findById($studentId) !== null) {
                $choix = $_POST['choix'] ?? '';
                $user = utilisateurConnecte();

                if ($choix === 'favori' && $entreprise !== null) {
                    $this->favoris->insertEntreprise($studentId, $entreprise->getId());
                } elseif ($choix === 'non' && $user !== null) {
                    $this->dislikes->insert($user['id'], $studentId);
                } else {
                    $_SESSION['profils_passes'][] = $studentId;
                }
            }
        }

        parse_str($_POST['retour'] ?? '', $retour);
        $filtres = $this->recupFiltres($retour, $this->students->findFormations());

        redirect('?url=etudiants&' . http_build_query($filtres));
    }

    public function recommencer(): void
    {
        $entreprise = $this->entrepriseConnectee();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($entreprise !== null) {
                $this->favoris->deleteEntreprise($entreprise->getId());
            }

            if (utilisateurConnecte() !== null) {
                $this->dislikes->deleteUser(utilisateurConnecte()['id']);
            }

            unset($_SESSION['profils_passes']);
            flash('Tous les profils sont de nouveau disponibles.');
        }

        $source = $_POST;
        if (isset($_POST['retour'])) {
            parse_str($_POST['retour'], $source);
        }

        $filtres = $this->recupFiltres($source, $this->students->findFormations());

        redirect('?url=etudiants&' . http_build_query($filtres));
    }

    public function retirerDislike(): void
    {
        $user = utilisateurConnecte();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user !== null) {
            $this->dislikes->delete($user['id'], (int) ($_POST['student_id'] ?? 0));
        }

        parse_str($_POST['retour'] ?? '', $retour);
        $filtres = $this->recupFiltres($retour, $this->students->findFormations());
        $options = array_filter(['favoris' => $retour['favoris'] ?? null, 'tous' => $retour['tous'] ?? null]);

        redirect('?url=etudiants&vue=grille&' . http_build_query($options + $filtres));
    }

    private function entrepriseConnectee(): ?Entreprise
    {
        $user = utilisateurConnecte();

        if ($user === null || $user['role'] !== User::ROLE_ENTREPRISE) {
            return null;
        }

        return $this->entreprises->findByUserId($user['id']);
    }

    private function recupFiltres(array $source, array $formations): array
    {
        $niveaux = array_map('intval', (array) ($source['niveau'] ?? []));

        return [
            'niveau' => array_values(array_intersect($niveaux, array_keys(self::ANNEES))),
            'formation' => array_values(array_intersect((array) ($source['formation'] ?? []), $formations)),
            'recherche' => array_values(array_intersect((array) ($source['recherche'] ?? []), UserController::RECHERCHES)),
        ];
    }
}

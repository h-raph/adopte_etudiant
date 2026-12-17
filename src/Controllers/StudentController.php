<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DislikeRepository;
use App\Models\Entreprise;
use App\Models\EntrepriseRepository;
use App\Models\ExperienceRepository;
use App\Models\FavoriteRepository;
use App\Models\Student;
use App\Models\StudentRepository;
use App\Models\User;

use function App\Helpers\estAdmin;
use function App\Helpers\flash;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\utilisateurConnecte;

class StudentController
{
    public const ANNEES = [1 => 'B1', 2 => 'B2', 3 => 'B3', 4 => 'M1', 5 => 'M2'];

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
            $exclus,
            estAdmin()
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
            'estAdmin' => estAdmin(),
            'retourAdmin' => '?' . ($_SERVER['QUERY_STRING'] ?? ''),
        ]);
    }

    /** Page profil d'un étudiant : ?url=profil&id=… */
    public function profil(): void
    {
        $student = $this->students->findById((int) ($_GET['id'] ?? 0));

        if ($student !== null && $student->getUserId() === (utilisateurConnecte()['id'] ?? null)) {
            redirect('?url=mon-profil');
        }

        if ($student !== null && estAdmin()) {
            redirect('?url=mon-profil&compte=' . $student->getUserId());
        }

        if ($student !== null && ($student->isMasque() || $student->isAdmin())) {
            (new HomeController())->notFound();
            return;
        }

        // Un étudiant indisponible n'apparaît pas dans les listes : sa page non plus
        if ($student === null || !$student->isDisponible()) {
            (new HomeController())->notFound();
            return;
        }

        $retour = $_GET['retour'] ?? '';
        $competences = $this->students->findCompetencesParEtudiant();

        render('students/profil', [
            'titre' => $student->getPseudo(),
            'retour' => str_starts_with($retour, '?url=etudiants') ? $retour : null,
            'student' => $student,
            'competences' => $this->students->findCompetences($student->getId()),
            'experiences' => (new ExperienceRepository())->findByStudentId($student->getId()),
            'estMoi' => false,
            'recommandations' => $this->recommandations($student, $competences),
            'themes' => $this->themesRares($competences),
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

        if (($_POST['vue'] ?? '') === 'grille') {
            $options = array_filter(['favoris' => $retour['favoris'] ?? null, 'tous' => $retour['tous'] ?? null]);
            redirect('?url=etudiants&vue=grille&' . http_build_query($options + $filtres));
        }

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

    private function recommandations(Student $student, array $competences): array
    {
        $siennes = $competences[$student->getId()] ?? [];

        $candidats = [];
        foreach ($this->students->findRecommandables($student->getId(), utilisateurConnecte()['id'] ?? 0) as $autre) {
            $candidats[] = $this->comparer($student, $autre, $siennes, $competences[$autre->getId()] ?? []);
        }

        if ($candidats === []) {
            return [];
        }

        usort($candidats, fn (array $a, array $b): int => $a['ecart'] <=> $b['ecart']);

        $proche = array_shift($candidats);
        $recommandations = [$proche['student']];

        $variantes = array_filter($candidats, fn (array $c): bool => $c['gros'] >= 2 && $c['student']->getFormation() === $student->getFormation());
        if ($variantes === []) {
            $variantes = array_filter($candidats, fn (array $c): bool => $c['gros'] >= 2);
        }
        if ($variantes === []) {
            $variantes = $candidats;
        }

        if ($variantes !== []) {
            $cle = array_key_first($variantes);
            $recommandations[] = $candidats[$cle]['student'];
            unset($candidats[$cle]);
        }

        $ailleurs = array_filter($candidats, fn (array $c): bool => $c['student']->getFormation() !== $student->getFormation());
        if ($ailleurs === []) {
            $ailleurs = $candidats;
        }

        if ($ailleurs !== []) {
            $recommandations[] = $ailleurs[array_rand($ailleurs)]['student'];
        }

        return $recommandations;
    }

    private function themesRares(array $competences): array
    {
        $frequences = array_count_values(array_merge(...array_values($competences)));

        $themes = [];
        foreach ($competences as $studentId => $liste) {
            $liste = array_diff($liste, ['Présentiel', 'Télétravail']);
            usort($liste, fn (string $a, string $b): int => $frequences[$a] <=> $frequences[$b]);
            $themes[$studentId] = array_slice($liste, 0, 3);
        }

        return $themes;
    }

    private function comparer(Student $student, Student $autre, array $siennes, array $leurs): array
    {
        $ecart = 0;
        $gros = 0;

        if ($autre->getFormation() !== $student->getFormation()) {
            $ecart += 6;
            $gros++;
        }

        $niveaux = [
            [$student->getNiveau(), $autre->getNiveau()],
            [$student->getMarketing(), $autre->getMarketing()],
            [$student->getDesign(), $autre->getDesign()],
            [$student->getDeveloppement(), $autre->getDeveloppement()],
        ];

        foreach ($niveaux as [$sien, $leur]) {
            $difference = abs($sien - $leur);
            $ecart += $difference;
            if ($difference >= 2) {
                $gros++;
            }
        }

        if ($autre->getRecherche() !== $student->getRecherche()) {
            $ecart += 2;
            $gros++;
        }

        if ($autre->getVille() !== $student->getVille()) {
            $ecart += 1;
            $gros++;
        }

        $communes = count(array_intersect($siennes, $leurs));
        $ecart += count($siennes) + count($leurs) - 2 * $communes;
        if ($siennes !== [] && $leurs !== [] && $communes === 0) {
            $gros++;
        }

        return ['student' => $autre, 'ecart' => $ecart, 'gros' => $gros];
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

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Entreprise;
use App\Models\EntrepriseRepository;
use App\Models\FavoriteRepository;
use App\Models\StudentRepository;
use App\Models\User;

use function App\Helpers\exigerRole;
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

    public function __construct()
    {
        $this->students = new StudentRepository();
        $this->entreprises = new EntrepriseRepository();
        $this->favoris = new FavoriteRepository();
    }

    public function index(): void
    {
        $vue = ($_GET['vue'] ?? '') === 'grille' ? 'grille' : 'swipe';

        $entrepriseId = 0;
        $exclus = [];

        if ($vue === 'swipe') {
            $entrepriseId = $this->entrepriseConnectee()->getId();
            $exclus = $_SESSION['profils_passes'] ?? [];
        }

        $formations = $this->students->findFormations();
        $filtres = $this->recupFiltres($_GET, $formations);

        $students = $this->students->findAProposer(
            $entrepriseId,
            $filtres['niveau'],
            $filtres['formation'],
            $filtres['recherche'],
            $exclus
        );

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
        ]);
    }

    public function swipe(): void
    {
        $entreprise = $this->entrepriseConnectee();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentId = (int) ($_POST['student_id'] ?? 0);

            if ($studentId > 0 && $this->students->findById($studentId) !== null) {
                if (($_POST['choix'] ?? '') === 'favori') {
                    $this->favoris->insertEntreprise($studentId, $entreprise->getId());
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
            $this->favoris->deleteEntreprise($entreprise->getId());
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

    private function entrepriseConnectee(): Entreprise
    {
        exigerRole(User::ROLE_ENTREPRISE);

        $entreprise = $this->entreprises->findByUserId(utilisateurConnecte()['id']);

        if ($entreprise === null) {
            redirect('?url=accueil');
        }

        return $entreprise;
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

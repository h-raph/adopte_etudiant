<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ExperienceRepository;
use App\Models\Quiz;
use App\Models\StudentRepository;

use function App\Helpers\redirect;
use function App\Helpers\render;

class QuizController
{
    private StudentRepository $students;
    private ExperienceRepository $experiences;
    private Quiz $quiz;

    public function __construct()
    {
        $this->students = new StudentRepository();
        $this->experiences = new ExperienceRepository();
        $this->quiz = new Quiz($this->students->findVilles());
    }

    public function index(): void
    {
        $etat = $this->etat();

        if ($this->estFini($etat)) {
            if ($etat['bonus'] !== 'pose' && !$this->bonusAPoser($etat)) {
                redirect('?url=quiz-resultats');
            }

            $etat['bonus'] = 'pose';
            $_SESSION['quiz'] = $etat;

            $etapes = [];
            foreach ($etat['reponses'] as $reponse) {
                $etapes[] = $reponse === 'jsp' ? 'passee' : 'faite';
            }
            $etapes[] = 'bonus';

            render('quiz/question', [
                'titre' => 'Divinator',
                'question' => Quiz::QUESTION_BONUS,
                'theme' => 'Question bonus',
                'etapes' => $etapes,
                'numero' => count($etapes),
            ]);
            return;
        }

        if ($etat['courante'] === null || !isset($this->quiz->questions()[$etat['courante']])) {
            $etat['courante'] = $this->choisirQuestion($this->profils(), $etat['reponses']);
            $etat['fini'] = $etat['courante'] === null;
            $_SESSION['quiz'] = $etat;

            if ($etat['fini']) {
                redirect('?url=quiz-resultats');
            }
        }

        $etapes = [];
        foreach ($etat['reponses'] as $reponse) {
            $etapes[] = $reponse === 'jsp' ? 'passee' : 'faite';
        }
        $etapes[] = 'courante';
        $etapes = array_pad($etapes, count($etapes) + Quiz::NOMBRE_QUESTIONS - $this->nombreCriteres($etat['reponses']) - 1, 'a-venir');

        render('quiz/question', [
            'titre' => 'Divinator',
            'question' => $this->quiz->questions()[$etat['courante']]['texte'],
            'theme' => Quiz::THEMES[$this->quiz->questions()[$etat['courante']]['theme']]['titre'],
            'etapes' => $etapes,
            'numero' => count($etat['reponses']) + 1,
        ]);
    }

    public function repondre(): void
    {
        $etat = $this->etat();
        $reponse = $_POST['reponse'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $etat['bonus'] === 'pose') {
            $etat['bonus'] = $reponse === 'oui' ? 'oui' : 'non';
            $_SESSION['quiz'] = $etat;
            redirect('?url=quiz-resultats');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $etat['courante'] === null || !in_array($reponse, ['oui', 'non', 'jsp'], true)) {
            redirect('?url=quiz');
        }

        $etat['reponses'][$etat['courante']] = $reponse;
        $etat['courante'] = null;
        $_SESSION['quiz'] = $etat;

        if ($this->estFini($etat)) {
            redirect('?url=quiz-resultats');
        }
        redirect('?url=quiz');
    }

    public function resultats(): void
    {
        $etat = $this->etat();

        if (!$this->estFini($etat) || $this->bonusAPoser($etat) || $etat['bonus'] === 'pose') {
            redirect('?url=quiz');
        }

        $bonus = $etat['bonus'] === 'oui' ? 1 : 0;
        $criteres = $this->nombreCriteres($etat['reponses']);
        $profils = $this->classement($etat['reponses'], $bonus);

        if ($bonus === 1) {
            usort($profils, fn (array $a, array $b) => [$b['accords'], $this->estAnge($b), $a['ecarts']] <=> [$a['accords'], $this->estAnge($a), $b['ecarts']]);

            if ($profils[0]['accords'] > $criteres) {
                $profils = array_fill(0, Quiz::NOMBRE_RESULTATS, $profils[0]);
            }
        }

        render('quiz/resultats', [
            'titre' => 'Divinator',
            'profils' => array_slice($profils, 0, Quiz::NOMBRE_RESULTATS),
            'criteres' => $criteres,
        ]);
    }

    public function recommencer(): void
    {
        unset($_SESSION['quiz']);
        redirect('?url=quiz');
    }

    private function etat(): array
    {
        return ($_SESSION['quiz'] ?? []) + ['reponses' => [], 'courante' => null, 'fini' => false, 'bonus' => null];
    }

    private function classement(array $reponses, int $bonus = 0): array
    {
        $profils = $this->profils();

        foreach ($profils as $cle => $profil) {
            $profils[$cle]['ecarts'] = $this->ecarts($profil, $reponses);
            $profils[$cle]['accords'] = $this->accords($profil, $reponses) + ($this->estAnge($profil) ? $bonus : 0);
            $profils[$cle]['manques'] = $this->manques($profil, $reponses);
        }

        usort($profils, fn (array $a, array $b) => [$a['ecarts'], $b['accords']] <=> [$b['ecarts'], $a['accords']]);

        return $profils;
    }

    private function bonusAPoser(array $etat): bool
    {
        if ($etat['bonus'] !== null) {
            return false;
        }

        $meilleurs = array_slice($this->classement($etat['reponses']), 0, Quiz::NOMBRE_RESULTATS);

        return array_filter($meilleurs, fn (array $profil) => $this->estAnge($profil)) !== [];
    }

    private function estAnge(array $profil): bool
    {
        $student = $profil['student'];

        return mb_strtolower($student->getNom()) === 'bequet' && mb_strtolower($student->getPrenom()) === 'ange';
    }

    private function nombreCriteres(array $reponses): int
    {
        return count(array_filter($reponses, fn (string $reponse) => $reponse !== 'jsp'));
    }

    private function estFini(array $etat): bool
    {
        return $etat['fini'] || $this->nombreCriteres($etat['reponses']) >= Quiz::NOMBRE_QUESTIONS;
    }

    private function manques(array $profil, array $reponses): array
    {
        $manques = [];
        foreach ($reponses as $id => $reponse) {
            if ($reponse !== 'jsp' && isset($this->quiz->questions()[$id]) && $this->respecte($profil, $id) !== ($reponse === 'oui')) {
                $manques[] = $this->quiz->ecart($this->quiz->questions()[$id], $reponse);
            }
        }

        return $manques;
    }

    private function profils(): array
    {
        $competences = $this->students->findCompetencesParEtudiant();
        $experiences = $this->experiences->countParEtudiant();

        $profils = [];
        foreach ($this->students->findAll() as $student) {
            if (!$student->isDisponible() || $student->isMasque()) {
                continue;
            }

            $profils[] = [
                'student' => $student,
                'competences' => $competences[$student->getId()] ?? [],
                'experiences' => (int) ($experiences[$student->getId()] ?? 0),
            ];
        }

        return $profils;
    }

    private function respecte(array $profil, string $id): bool
    {
        return $this->quiz->correspond($this->quiz->questions()[$id], $profil['student'], $profil['competences'], $profil['experiences']);
    }

    private function ecarts(array $profil, array $reponses): int
    {
        $ecarts = 0;
        foreach ($reponses as $id => $reponse) {
            if ($reponse !== 'jsp' && isset($this->quiz->questions()[$id]) && $this->respecte($profil, $id) !== ($reponse === 'oui')) {
                $ecarts++;
            }
        }

        return $ecarts;
    }

    private function accords(array $profil, array $reponses): int
    {
        $accords = 0;
        foreach ($reponses as $id => $reponse) {
            if ($reponse !== 'jsp' && isset($this->quiz->questions()[$id]) && $this->respecte($profil, $id) === ($reponse === 'oui')) {
                $accords++;
            }
        }

        return $accords;
    }

    private function choisirQuestion(array $profils, array $reponses): ?string
    {
        $poids = [];
        foreach ($profils as $cle => $profil) {
            $poids[$cle] = 0.25 ** $this->ecarts($profil, $reponses);
        }
        $total = array_sum($poids);

        $ids = $this->quiz->questionsPosables($reponses);
        shuffle($ids);

        $notes = [];
        foreach ($ids as $id) {
            $oui = 0;
            foreach ($profils as $cle => $profil) {
                if ($this->respecte($profil, $id)) {
                    $oui += $poids[$cle];
                }
            }

            $notes[$id] = min($oui, $total - $oui);
        }

        arsort($notes);
        $meilleures = array_slice(array_keys($notes), 0, Quiz::NOMBRE_CHOIX);

        if ($meilleures === []) {
            return null;
        }
        return $meilleures[array_rand($meilleures)];
    }
}

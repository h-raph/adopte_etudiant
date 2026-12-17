<?php

declare(strict_types=1);

namespace App\Models;

class Quiz
{
    public const NOMBRE_QUESTIONS = 5;
    public const NOMBRE_CHOIX = 3;
    public const MAX_PAR_THEME = 2;
    public const NOMBRE_RESULTATS = 3;

    public const QUESTION_BONUS = 'Aimez-vous les jeux de hasard ?';

    public const MODES = ['Présentiel', 'Télétravail'];

    public const THEMES = [
        'metier' => ['titre' => 'Métier'],
        'outils' => ['titre' => 'Outils'],
        'profil' => ['titre' => 'Profil'],
        'lieu' => ['titre' => 'Contrat et lieu'],
    ];

    public const EXCLUSIONS = [
        'teletravail' => ['ville'],
    ];

    public const QUESTIONS = [
        'dev' => ['theme' => 'metier', 'texte' => 'Cherchez-vous un étudiant en Développement IA et Data ?', 'critere' => 'en Développement IA et Data', 'type' => 'formation', 'valeur' => 'Développement IA et Data'],
        'design' => ['theme' => 'metier', 'texte' => 'Cherchez-vous un étudiant en Design Création Numérique ?', 'critere' => 'en Design Création Numérique', 'type' => 'formation', 'valeur' => 'Design Création Numérique', 'si' => ['dev' => ['jsp']]],
        'marketing' => ['theme' => 'metier', 'texte' => 'Cherchez-vous un étudiant en Marketing Digital ?', 'critere' => 'en Marketing Digital', 'type' => 'formation', 'valeur' => 'Marketing Digital', 'si' => ['dev' => ['jsp'], 'design' => ['jsp']]],

        'adobe' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un qui maîtrise la suite Adobe (Photoshop, Illustrator) ?', 'critere' => 'à l\'aise sur la suite Adobe', 'type' => 'skills', 'valeur' => [['Photoshop', 'Illustrator'], 1], 'branches' => ['creatif', 'design']],
        'figma' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un qui maquette des sites et des applis sur Figma ?', 'critere' => 'à l\'aise sur Figma', 'type' => 'skills', 'valeur' => [['Figma'], 1], 'branches' => ['creatif', 'design', 'dev'], 'si' => ['adobe' => ['oui', 'jsp', '']]],
        'video' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un qui fait de la vidéo ou de la 3D (Premiere Pro, Blender) ?', 'critere' => 'profil vidéo ou 3D', 'type' => 'skills', 'valeur' => [['Premiere Pro', 'Blender'], 1], 'branches' => ['creatif', 'design'], 'si' => ['adobe' => ['oui', 'jsp', '']]],
        'reseaux' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un qui gère vos réseaux sociaux ?', 'critere' => 'à l\'aise sur les réseaux sociaux', 'type' => 'skills', 'valeur' => [['Réseaux sociaux'], 1], 'branches' => ['creatif', 'marketing'], 'si' => ['adobe' => ['non', 'jsp', '']]],
        'seo' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un qui améliore votre référencement (SEO) ?', 'critere' => 'à l\'aise en SEO', 'type' => 'skills', 'valeur' => [['SEO'], 1], 'branches' => ['creatif', 'marketing'], 'si' => ['adobe' => ['non', 'jsp', '']]],
        'back-end' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un pour le côté serveur (PHP, SQL, API) ?', 'critere' => 'profil back-end', 'type' => 'skills', 'valeur' => [['PHP', 'SQL', 'MySQL', 'Node.js', 'Express.js', 'API REST'], 1], 'branches' => ['dev']],
        'front' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un qui crée des interfaces web (HTML, CSS, JavaScript) ?', 'critere' => 'à l\'aise en front (HTML, CSS, JS)', 'type' => 'skills', 'valeur' => [['HTML / CSS', 'JavaScript', 'Next.js'], 1], 'branches' => ['dev']],
        'python' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un qui code en Python ?', 'critere' => 'développeur Python', 'type' => 'skills', 'valeur' => [['Python'], 1], 'branches' => ['dev']],
        'donnees' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un à l\'aise avec les données (SQL, Python) ?', 'critere' => 'à l\'aise avec les données', 'type' => 'skills', 'valeur' => [['Python', 'SQL', 'MySQL'], 1], 'branches' => ['dev', 'marketing']],

        'plus-marketing' => ['theme' => 'profil', 'texte' => 'Cherchez-vous quelqu\'un qui a aussi le sens du marketing (vente, communication) ?', 'critere' => 'avec des bases en marketing', 'type' => 'domaine', 'valeur' => ['marketing', 1], 'branches' => ['creatif', 'design', 'dev']],
        'plus-design' => ['theme' => 'profil', 'texte' => 'Cherchez-vous quelqu\'un qui a aussi l\'œil d\'un designer ?', 'critere' => 'avec des bases en design', 'type' => 'domaine', 'valeur' => ['design', 1], 'branches' => ['dev', 'marketing']],
        'plus-dev' => ['theme' => 'profil', 'texte' => 'Cherchez-vous quelqu\'un qui sait aussi un peu coder ?', 'critere' => 'avec des bases en développement', 'type' => 'domaine', 'valeur' => ['developpement', 1], 'branches' => ['creatif', 'design', 'marketing']],
        'polyvalent' => ['theme' => 'profil', 'texte' => 'Cherchez-vous un profil polyvalent, efficace dans plusieurs domaines ?', 'critere' => 'polyvalent', 'type' => 'polyvalent', 'valeur' => 2],
        'specialiste' => ['theme' => 'profil', 'texte' => 'Cherchez-vous un spécialiste très pointu dans son domaine ?', 'critere' => 'spécialiste pointu', 'type' => 'specialiste', 'valeur' => 3],
        'debutant' => ['theme' => 'profil', 'texte' => 'Cherchez-vous un profil débutant, à former ?', 'critere' => 'débutant', 'type' => 'niveau_max', 'valeur' => 2],
        'bac-3' => ['theme' => 'profil', 'texte' => 'Cherchez-vous un étudiant en B3 ou plus ?', 'critere' => 'en B3 ou plus', 'type' => 'niveau_min', 'valeur' => 3],
        'experience' => ['theme' => 'profil', 'texte' => 'Cherchez-vous quelqu\'un qui a déjà de l\'expérience ?', 'critere' => 'expérimenté', 'type' => 'experience', 'valeur' => null],

        'alternance' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous un alternant ?', 'critere' => 'dispo en alternance', 'type' => 'recherche', 'valeur' => 'Alternance'],
        'stage' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous un stagiaire ?', 'critere' => 'dispo en stage', 'type' => 'recherche', 'valeur' => 'Stage'],
        'teletravail' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous quelqu\'un en télétravail ?', 'critere' => 'OK en télétravail', 'type' => 'mode', 'valeur' => 'Télétravail'],
        'presentiel' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous quelqu\'un sur place, en présentiel ?', 'critere' => 'OK en présentiel', 'type' => 'mode', 'valeur' => 'Présentiel'],
    ];

    private array $questions;

    public function __construct(array $villes = [])
    {
        $this->questions = self::QUESTIONS;

        foreach ($villes as $ville) {
            $this->questions['ville-' . mb_strtolower($ville)] = ['theme' => 'lieu', 'texte' => 'Cherchez-vous quelqu\'un basé à ' . $ville . ' ?', 'critere' => 'basé à ' . $ville, 'type' => 'ville', 'valeur' => [$ville]];
        }
    }

    public function questions(): array
    {
        return $this->questions;
    }

    public function correspond(array $question, Student $student, array $competences, int $experiences): bool
    {
        $valeur = $question['valeur'];

        return match ($question['type']) {
            'formation' => $student->getFormation() === $valeur,
            'skills' => count(array_intersect($valeur[0], $competences)) >= $valeur[1],
            'mode' => in_array($valeur, $competences, true) || array_intersect(self::MODES, $competences) === [],
            'polyvalent' => count(array_filter($this->domaines($student), fn (int $niveau) => $niveau >= 2)) >= $valeur,
            'specialiste' => max($this->domaines($student)) >= $valeur,
            'niveau_min' => $student->getNiveau() >= $valeur,
            'niveau_max' => $student->getNiveau() <= $valeur,
            'recherche' => $student->getRecherche() === $valeur || $student->getRecherche() === 'Stage ou alternance',
            'domaine' => $this->niveauDomaine($student, $valeur[0]) >= $valeur[1],
            'ville' => in_array($student->getVille(), $valeur, true),
            'experience' => $experiences > 0,
            default => false,
        };
    }

    public function ecart(array $question, string $reponse): string
    {
        $critere = $question['critere'];

        if ($reponse === 'oui') {
            return 'Pas ' . $critere;
        }
        return mb_strtoupper(mb_substr($critere, 0, 1)) . mb_substr($critere, 1);
    }

    public function questionsPosables(array $reponses): array
    {
        $branche = $this->branche($reponses);

        $typesExclus = [];
        foreach (self::EXCLUSIONS as $id => $types) {
            if (($reponses[$id] ?? '') === 'oui') {
                $typesExclus = array_merge($typesExclus, $types);
            }
        }

        $ids = [];
        foreach ($this->questions as $id => $question) {
            if (isset($reponses[$id]) || in_array($question['type'], $typesExclus, true)) {
                continue;
            }
            if ($this->nombreReponses($question['theme'], $reponses) >= self::MAX_PAR_THEME) {
                continue;
            }
            if ($branche !== null && isset($question['branches']) && !in_array($branche, $question['branches'], true)) {
                continue;
            }
            if (!$this->conditionsRemplies($question['si'] ?? [], $reponses)) {
                continue;
            }
            $ids[] = $id;
        }

        return $ids;
    }

    private function nombreReponses(string $theme, array $reponses): int
    {
        $nombre = 0;
        foreach ($reponses as $id => $reponse) {
            if ($reponse !== 'jsp' && ($this->questions[$id]['theme'] ?? '') === $theme) {
                $nombre++;
            }
        }

        return $nombre;
    }

    private function conditionsRemplies(array $conditions, array $reponses): bool
    {
        foreach ($conditions as $id => $attendues) {
            if (!in_array($reponses[$id] ?? '', $attendues, true)) {
                return false;
            }
        }

        return true;
    }

    private function branche(array $reponses): ?string
    {
        foreach (['dev', 'design', 'marketing'] as $id) {
            if (($reponses[$id] ?? '') === 'oui') {
                return $id;
            }
        }
        if (($reponses['dev'] ?? '') === 'non') {
            return 'creatif';
        }

        return null;
    }

    private function domaines(Student $student): array
    {
        return [$student->getDeveloppement(), $student->getDesign(), $student->getMarketing()];
    }

    private function niveauDomaine(Student $student, string $domaine): int
    {
        return match ($domaine) {
            'developpement' => $student->getDeveloppement(),
            'design' => $student->getDesign(),
            default => $student->getMarketing(),
        };
    }
}

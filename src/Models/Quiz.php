<?php

declare(strict_types=1);

namespace App\Models;

class Quiz
{
    public const NOMBRE_QUESTIONS = 5;
    public const NOMBRE_CHOIX = 2;
    public const NOMBRE_RESULTATS = 3;

    public const QUESTION_BONUS = 'Aimez-vous les jeux de hasard ?';

    public const MODES = ['Présentiel', 'Télétravail'];

    public const THEMES = [
        'metier' => ['titre' => 'Métier', 'quota' => 1],
        'outils' => ['titre' => 'Outils', 'quota' => 2],
        'profil' => ['titre' => 'Profil', 'quota' => 1],
        'lieu' => ['titre' => 'Contrat et lieu', 'quota' => 1],
    ];

    public const EXCLUSIONS = [
        'teletravail' => ['ville'],
    ];

    public const QUESTIONS = [
        'dev' => ['theme' => 'metier', 'texte' => 'Cherchez-vous avant tout un développeur ?', 'critere' => 'développeur avant tout', 'type' => 'principal', 'valeur' => 'developpement'],
        'design' => ['theme' => 'metier', 'texte' => 'Cherchez-vous avant tout un designer ?', 'critere' => 'designer avant tout', 'type' => 'principal', 'valeur' => 'design', 'si' => ['dev' => ['jsp']]],
        'marketing' => ['theme' => 'metier', 'texte' => 'Cherchez-vous avant tout un profil marketing ?', 'critere' => 'marketing avant tout', 'type' => 'principal', 'valeur' => 'marketing', 'si' => ['dev' => ['jsp'], 'design' => ['jsp']]],

        'adobe' => ['theme' => 'outils', 'texte' => 'Cherchez-vous quelqu\'un qui maîtrise la suite Adobe (Photoshop, Illustrator) ?', 'critere' => 'à l\'aise sur la suite Adobe', 'type' => 'skills', 'valeur' => [['Photoshop', 'Illustrator'], 1], 'branches' => ['creatif', 'design'], 'prioritaire' => true],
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
        'bac-3' => ['theme' => 'profil', 'texte' => 'Cherchez-vous au moins un Bac +3 ?', 'critere' => 'au moins Bac +3', 'type' => 'niveau_min', 'valeur' => 3],
        'experience' => ['theme' => 'profil', 'texte' => 'Cherchez-vous quelqu\'un qui a déjà de l\'expérience ?', 'critere' => 'expérimenté', 'type' => 'experience', 'valeur' => null],

        'alternance' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous un alternant ?', 'critere' => 'dispo en alternance', 'type' => 'recherche', 'valeur' => 'Alternance'],
        'stage' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous un stagiaire ?', 'critere' => 'dispo en stage', 'type' => 'recherche', 'valeur' => 'Stage'],
        'teletravail' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous quelqu\'un en télétravail ?', 'critere' => 'OK en télétravail', 'type' => 'mode', 'valeur' => 'Télétravail'],
        'presentiel' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous quelqu\'un sur place, en présentiel ?', 'critere' => 'OK en présentiel', 'type' => 'mode', 'valeur' => 'Présentiel'],
        'paris' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous quelqu\'un basé à Paris ?', 'critere' => 'basé à Paris', 'type' => 'ville', 'valeur' => ['Paris']],
        'lyon' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous quelqu\'un basé à Lyon ?', 'critere' => 'basé à Lyon', 'type' => 'ville', 'valeur' => ['Lyon']],
        'sud' => ['theme' => 'lieu', 'texte' => 'Cherchez-vous quelqu\'un dans le sud de la France ?', 'critere' => 'dans le sud', 'type' => 'ville', 'valeur' => ['Marseille', 'Toulouse', 'Montpellier', 'Bordeaux', 'Nice']],
    ];

    public function correspond(array $question, Student $student, array $competences, int $experiences): bool
    {
        $valeur = $question['valeur'];

        return match ($question['type']) {
            'principal' => $this->niveauDomaine($student, $valeur) >= max(1, ...$this->domaines($student)),
            'skills' => count(array_intersect($valeur[0], $competences)) >= $valeur[1],
            'mode' => in_array($valeur, $competences, true) || array_intersect(self::MODES, $competences) === [],
            'polyvalent' => count(array_filter($this->domaines($student), fn (int $niveau) => $niveau >= 2)) >= $valeur,
            'specialiste' => max($this->domaines($student)) >= $valeur,
            'niveau_min' => $student->getNiveau() >= $valeur,
            'niveau_max' => $student->getNiveau() <= $valeur,
            'recherche' => $student->getRecherche() === $valeur,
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

    public function themeCourant(array $reponses): ?string
    {
        foreach (self::THEMES as $theme => $infos) {
            if ($this->nombreReponses($theme, $reponses) < $infos['quota'] && $this->questionsPosables($theme, $reponses) !== []) {
                return $theme;
            }
        }

        return null;
    }

    public function questionsPosables(string $theme, array $reponses): array
    {
        $branche = $this->branche($reponses);

        $typesExclus = [];
        foreach (self::EXCLUSIONS as $id => $types) {
            if (($reponses[$id] ?? '') === 'oui') {
                $typesExclus = array_merge($typesExclus, $types);
            }
        }

        $ids = [];
        foreach (self::QUESTIONS as $id => $question) {
            if ($question['theme'] !== $theme || isset($reponses[$id]) || in_array($question['type'], $typesExclus, true)) {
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
            if ($reponse !== 'jsp' && (self::QUESTIONS[$id]['theme'] ?? '') === $theme) {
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

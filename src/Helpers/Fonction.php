<?php

namespace App\Helpers;

/** Échappe un texte pour l'afficher dans le HTML : <?= e($titre) ?> */
function e(mixed $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function hydrate(string $class, array $row): object
{
    $objet = new $class();

    foreach ($row as $colonne => $valeur) {
        $setter = 'set' . str_replace('_', '', ucwords($colonne, '_'));

        if (method_exists($objet, $setter)) {
            $objet->$setter($valeur);
        }
    }

    return $objet;
}

function render(string $view, array $data = []): void
{
    $fichier = __DIR__ . '/../Views/' . $view . '.php';

    if (!file_exists($fichier)) {
        throw new \Exception("Le fichier de vue '$fichier' n'existe pas.");
    }

    extract($data);

    ob_start();
    require $fichier;
    $content = ob_get_clean();

    require __DIR__ . '/../Views/layout.php';
}

function asset(string $chemin): string
{
    $fichier = __DIR__ . '/../../public/' . $chemin;

    return $chemin . (is_file($fichier) ? '?v=' . filemtime($fichier) : '');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

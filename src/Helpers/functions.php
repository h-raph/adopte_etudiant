<?php

namespace App\Helpers;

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
    extract($data);

    ob_start();
    require __DIR__ . '/../Views/' . $view . '.php';
    $content = ob_get_clean();

    require __DIR__ . '/../Views/layout.php';
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

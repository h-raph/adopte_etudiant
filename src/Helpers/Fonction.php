<?php

namespace App\Helpers;

/** Échappe un texte pour l'afficher dans le HTML : <?= e($titre) ?> */
function e(mixed $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

/** Couleur de fond des initiales d'un étudiant sans photo : toujours la même pour un étudiant. */
function couleurProfil(int $id): string
{
    return ['turquoise', 'bleu', 'rose', 'noir'][$id % 4];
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

/* ---------- Fichiers envoyés (CV, photos, bannières, images de projets) ---------- */

const FICHIER_TAILLE_MAX = 5 * 1024 * 1024;
const TYPES_IMAGE = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const TYPES_PDF = ['application/pdf' => 'pdf'];

/** Un fichier a-t-il été choisi dans ce champ ? */
function fichierEnvoye(string $champ): bool
{
    return is_array($_FILES[$champ] ?? null) && $_FILES[$champ]['error'] !== UPLOAD_ERR_NO_FILE;
}

/**
 * Renvoie un message d'erreur, ou null si le fichier est valide.
 * Le type est lu dans le contenu du fichier : son nom peut mentir.
 */
function erreurFichier(string $champ, array $types): ?string
{
    $fichier = $_FILES[$champ];

    if (in_array($fichier['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $fichier['size'] > FICHIER_TAILLE_MAX) {
        return 'Le fichier ne doit pas dépasser 5 Mo.';
    }

    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return "Le fichier n'a pas pu être envoyé, réessayez.";
    }

    if (!isset($types[mime_content_type($fichier['tmp_name'])])) {
        return 'Format non accepté. Formats possibles : ' . strtoupper(implode(', ', $types)) . '.';
    }

    return null;
}

/** Range un fichier déjà validé dans public/assets/uploads/$dossier et renvoie son nouveau nom. */
function enregistrerFichier(string $champ, array $types, string $dossier): string
{
    $fichier = $_FILES[$champ];
    $chemin = cheminUploads($dossier);

    if (!is_dir($chemin)) {
        mkdir($chemin, 0755, true);
    }

    // Nom au hasard : pas de collision, et l'extension vient du type réel
    $nom = bin2hex(random_bytes(16)) . '.' . $types[mime_content_type($fichier['tmp_name'])];

    if (!move_uploaded_file($fichier['tmp_name'], $chemin . $nom)) {
        throw new \RuntimeException("Impossible d'enregistrer le fichier dans $chemin");
    }

    return $nom;
}

function supprimerFichier(?string $nom, string $dossier): void
{
    if ($nom !== null && is_file(cheminUploads($dossier) . basename($nom))) {
        unlink(cheminUploads($dossier) . basename($nom));
    }
}

/**
 * Adresse de la photo de profil : celle envoyée par l'étudiant, sinon celle de démonstration (BDD.sql).
 * null s'il n'y en a pas : on affiche alors les initiales.
 */
function cheminPhoto(?string $photo): ?string
{
    if ($photo === null || $photo === '') {
        return null;
    }

    foreach (['assets/uploads/photos/', 'assets/img/etudiants/'] as $dossier) {
        if (is_file(__DIR__ . '/../../public/' . $dossier . $photo)) {
            return $dossier . $photo;
        }
    }

    return null;
}

function cheminUploads(string $dossier): string
{
    return __DIR__ . '/../../public/assets/uploads/' . $dossier . '/';
}

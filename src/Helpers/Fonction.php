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

function formaterPrenom(string $prenom): string
{
    return preg_replace_callback('/(^|[\s-])(\p{L})/u', fn (array $morceaux) => $morceaux[1] . mb_strtoupper($morceaux[2]), mb_strtolower($prenom));
}

function formaterNom(string $nom): string
{
    $accents = ['à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'ae', 'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'œ' => 'oe', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ÿ' => 'y'];

    return mb_strtoupper(strtr(mb_strtolower($nom), $accents));
}

const IMAGE_PHOTO = [720, 720];
const IMAGE_BANNIERE = [1920, 1080];
const IMAGE_PROJET = [1080, 1920];

function enregistrerImage(string $champ, string $dossier, array $tailleMax): string
{
    ini_set('memory_limit', '512M');
    $fichier = $_FILES[$champ]['tmp_name'];
    $source = imagecreatefromstring(file_get_contents($fichier));

    $orientation = function_exists('exif_read_data') && mime_content_type($fichier) === 'image/jpeg' ? (@exif_read_data($fichier)['Orientation'] ?? 1) : 1;
    $source = match ($orientation) {
        3 => imagerotate($source, 180, 0),
        6 => imagerotate($source, -90, 0),
        8 => imagerotate($source, 90, 0),
        default => $source,
    };

    $largeur = imagesx($source);
    $hauteur = imagesy($source);
    $ratio = min(1, $tailleMax[0] / $largeur, $tailleMax[1] / $hauteur);
    $nouvelleLargeur = max(1, (int) round($largeur * $ratio));
    $nouvelleHauteur = max(1, (int) round($hauteur * $ratio));

    $image = imagecreatetruecolor($nouvelleLargeur, $nouvelleHauteur);
    imagealphablending($image, false);
    imagesavealpha($image, true);
    imagecopyresampled($image, $source, 0, 0, 0, 0, $nouvelleLargeur, $nouvelleHauteur, $largeur, $hauteur);

    $chemin = __DIR__ . '/../../public/assets/' . $dossier . '/';
    if (!is_dir($chemin)) {
        mkdir($chemin, 0755, true);
    }

    $nom = 'u-' . bin2hex(random_bytes(16)) . '.webp';
    imagewebp($image, $chemin . $nom, 75);

    return $nom;
}

function supprimerImage(?string $nom, string $dossier): void
{
    $chemin = __DIR__ . '/../../public/assets/' . $dossier . '/' . basename((string) $nom);

    if ($nom !== null && str_starts_with($nom, 'u-') && is_file($chemin)) {
        unlink($chemin);
    }
}

const TYPES_PIECE = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

function cheminPieces(): string
{
    return __DIR__ . '/../../storage/verifications/';
}

function enregistrerPiece(string $champ): string
{
    $chemin = cheminPieces();
    if (!is_dir($chemin)) {
        mkdir($chemin, 0755, true);
    }

    $nom = bin2hex(random_bytes(16)) . '.' . TYPES_PIECE[mime_content_type($_FILES[$champ]['tmp_name'])];
    move_uploaded_file($_FILES[$champ]['tmp_name'], $chemin . $nom);

    return $nom;
}

function supprimerPiece(string $nom): void
{
    $chemin = cheminPieces() . basename($nom);

    if (is_file($chemin)) {
        unlink($chemin);
    }
}

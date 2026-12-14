<?php

/** Échappe un texte pour l'afficher dans le HTML : <?= e($titre) ?> */
function e(?string $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}


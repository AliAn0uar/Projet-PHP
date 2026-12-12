<?php

// Protection contre les failles XSS
function e($texte) {
    return htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
}

// Nettoyage d'un champ texte
function champ($valeur) {
    return trim((string)$valeur);
}

// Afficher l'état de disponibilité selon le nombre d'exemplaires
function libelleDisponibilite($exemplaires) {
    return ((int)$exemplaires > 0) ? "Disponible" : "Indisponible";
}

// Récupérer uniquement les livres marqués comme nouveaux
function nouveautes($livres) {
    $resultat = [];
    foreach ($livres as $livre) {
        if (!empty($livre['nouveau'])) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}
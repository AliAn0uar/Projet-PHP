<?php

function validerLivre($livre, $categories) {
    $erreurs = [];

    if ($livre['titre'] == '') {
        $erreurs['titre'] = "Le titre est obligatoire.";
    } elseif (strlen($livre['titre']) < 2) {
        $erreurs['titre'] = "Le titre est trop court.";
    }

    if ($livre['auteur'] == '') {
        $erreurs['auteur'] = "L'auteur est obligatoire.";
    }

    $ids = array_column($categories, 'id');
    if ($livre['categorie_id'] == '' || !in_array($livre['categorie_id'], $ids)) {
        $erreurs['categorie_id'] = "Veuillez choisir une catégorie.";
    }

    if ($livre['exemplaires'] === '' || !is_numeric($livre['exemplaires']) || $livre['exemplaires'] < 0) {
        $erreurs['exemplaires'] = "Le nombre d'exemplaires doit être 0 ou plus.";
    }

    if ($livre['annee'] != '') {
        if (!is_numeric($livre['annee']) || $livre['annee'] < 1 || $livre['annee'] > date('Y')) {
            $erreurs['annee'] = "Veuillez entrer une année valide.";
        }
    }

    return $erreurs;
}
?>
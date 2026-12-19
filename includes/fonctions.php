<?php

function e($texte) {
    return htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
}

function champ($valeur) {
    return trim((string)$valeur);
}

function libelleDisponibilite($exemplaires) {
    return (int)$exemplaires > 0 ? "Disponible" : "Indisponible";
}

function nouveautes($livres) {
    $resultat = [];
    foreach ($livres as $livre) {
        if (!empty($livre['nouveau'])) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}

function categories($livres) {
    $resultat = [];
    foreach ($livres as $livre) {
        if (!in_array($livre['categorie'], $resultat, true)) {
            $resultat[] = $livre['categorie'];
        }
    }
    sort($resultat);
    return $resultat;
}

function rechercherLivres($livres, $motCle) {
    $resultat = [];
    foreach ($livres as $livre) {
        if (stripos($livre['titre'], $motCle) !== false || stripos($livre['auteur'], $motCle) !== false) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}

function livresParCategorie($livres, $categorie) {
    $resultat = [];
    foreach ($livres as $livre) {
        if ($livre['categorie'] === $categorie) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}

function trouverLivre($livres, $id) {
    foreach ($livres as $livre) {
        if ($livre['id'] === $id) {
            return $livre;
        }
    }
    return null;
}
//Chercher avec email
function trouverUtilisateur($users, $email) {
    foreach ($users as $u) {
        if ($u['email'] == $email) {
            return $u;
        }
    }
    return false;
}

//Enregistrer 
function connecter($users) {
    $_SESSION['utilisateur'] = $users;
}

//Verifier 
function utilisateurConnecte() {
    if (isset($_SESSION['utilisateur'])) {
        return $_SESSION['utilisateur'];
    }
    return false;
}

//Deconnecter 
function deconnecter() {
    unset($_SESSION['utilisateur']);
}
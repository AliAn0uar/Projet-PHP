<?php

function e($texte) {
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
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




function erreurChamp($erreurs, $champ) {
    if (isset($erreurs[$champ])) {
        return '<p class="erreur">' . e($erreurs[$champ]) . '</p>';
    }
    return '';
}

function tokenCsrf() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifierCsrf($token) {
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
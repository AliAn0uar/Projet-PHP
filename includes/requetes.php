<?php

function compterLivres($pdo) {
    $req = $pdo->query("SELECT COUNT(*) FROM livres");
    return $req->fetchColumn();
}

function listerCategories($pdo) {
    $req = $pdo->query("SELECT * FROM categories ORDER BY nom");
    return $req->fetchAll();
}

function listerLivres($pdo, $par_page, $debut) {
    $sql = "SELECT livres.*, categories.nom AS categorie
            FROM livres
            JOIN categories ON livres.categorie_id = categories.id
            ORDER BY livres.id DESC
            LIMIT :par_page OFFSET :debut";

    $req = $pdo->prepare($sql);
    $req->bindValue(':par_page', $par_page, PDO::PARAM_INT);
    $req->bindValue(':debut', $debut, PDO::PARAM_INT);
    $req->execute();

    return $req->fetchAll();
}

function trouverLivre($pdo, $id) {
    $sql = "SELECT livres.*, categories.nom AS categorie
            FROM livres
            JOIN categories ON livres.categorie_id = categories.id
            WHERE livres.id = ?";

    $req = $pdo->prepare($sql);
    $req->execute([$id]);

    return $req->fetch();
}

function enregistrerMessage($pdo, $nom, $email, $objet, $message) {
    $sql = "INSERT INTO messages (nom, email, objet, message) VALUES (?, ?, ?, ?)";
    $req = $pdo->prepare($sql);
    $req->execute([$nom, $email, $objet, $message]);
}
function tousLesLivres($pdo) {
    $sql = "SELECT livres.*, categories.nom AS categorie
            FROM livres
            JOIN categories ON livres.categorie_id = categories.id
            ORDER BY livres.id DESC";
    $req = $pdo->query($sql);
    return $req->fetchAll();
}

function ajouterLivre($pdo, $livre) {
    $annee = ($livre['annee'] === '') ? null : (int) $livre['annee'];

    $sql = "INSERT INTO livres (titre, auteur, categorie_id, annee, exemplaires, nouveau)
            VALUES (?, ?, ?, ?, ?, ?)";
    $req = $pdo->prepare($sql);
    $req->execute([
        $livre['titre'],
        $livre['auteur'],
        (int) $livre['categorie_id'],
        $annee,
        (int) $livre['exemplaires'],
        $livre['nouveau'] ? 1 : 0
    ]);
}

function modifierLivre($pdo, $id, $livre) {
    $annee = ($livre['annee'] === '') ? null : (int) $livre['annee'];

    $sql = "UPDATE livres
            SET titre = ?, auteur = ?, categorie_id = ?, annee = ?, exemplaires = ?, nouveau = ?
            WHERE id = ?";
    $req = $pdo->prepare($sql);
    $req->execute([
        $livre['titre'],
        $livre['auteur'],
        (int) $livre['categorie_id'],
        $annee,
        (int) $livre['exemplaires'],
        $livre['nouveau'] ? 1 : 0,
        $id
    ]);
}

function supprimerLivre($pdo, $id) {
    $req = $pdo->prepare("DELETE FROM livres WHERE id = ?");
    $req->execute([$id]);
}
function trouverUtilisateurParEmail($pdo, $email) {
    $req = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);
    return $req->fetch();
}

function ajouterUtilisateur($pdo, $nom, $email, $mot_de_passe_hache) {
    $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'membre')";
    $req = $pdo->prepare($sql);
    $req->execute([$nom, $email, $mot_de_passe_hache]);
}
?>
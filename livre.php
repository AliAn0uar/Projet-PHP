<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/requetes.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $livre = trouverLivre($pdo, $id);
} else {
    $livre = false;
}

if ($livre) {
    $titrePage = $livre['titre'];
} else {
    $titrePage = "Livre introuvable";
}

require 'includes/header.php';
?>

<?php if ($livre): ?>
    <h2><?= e($livre['titre']) ?></h2>
    <ul>
        <li>Auteur : <?= e($livre['auteur']) ?></li>
        <li>Catégorie : <?= e($livre['categorie']) ?></li>
        <li>Année : <?= $livre['annee'] ?></li>
        <li>Exemplaires : <?= $livre['exemplaires'] ?></li>
    </ul>
<?php else: ?>
    <h2>Livre introuvable</h2>
    <p>Ce livre n'existe pas dans la base.</p>
<?php endif; ?>

<p><a href="catalogue.php">Retour au catalogue</a></p>

<?php require 'includes/footer.php'; ?>
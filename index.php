<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/requetes.php';

$titrePage = "Accueil";
$nb_livres = compterLivres($pdo);
$livres = listerLivres($pdo, 3, 0);

require 'includes/header.php';
?>

<h2>Bienvenue à la <?= NOM_SITE ?></h2>
<p>Nous avons actuellement <?= $nb_livres ?> livres dans la bibliothèque.</p>

<h3>Derniers livres ajoutés</h3>
<ul>
    <?php foreach ($livres as $livre): ?>
        <li>
            <a href="livre.php?id=<?= $livre['id'] ?>"><?= e($livre['titre']) ?></a>
            (<?= e($livre['auteur']) ?>)
        </li>
    <?php endforeach; ?>
</ul>

<?php require 'includes/footer.php'; ?>
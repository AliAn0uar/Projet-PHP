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

<section class="library-gallery">
    <figure class="photo-card photo-wide">
        <img src="images/bib1.jpg" alt="Salle de lecture avec grandes tables en bois et lampes">
        <figcaption>Notre grande salle de lecture</figcaption>
    </figure>

    <figure class="photo-card photo-tall">
        <img src="images/bib.jpg" alt="Espace d'étude lumineux près des fenêtres">
        <figcaption>Espace calme et lumineux pour travailler</figcaption>
    </figure>
</section>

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
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';
$titrePage = "À propos";
$totalLivres = count($livres);
$totalExemplaires = 0;
$totalNouveautes = 0;
foreach ($livres as $livre) {
    $totalExemplaires += $livre["exemplaires"];
    if ($livre["nouveau"]) {
        $totalNouveautes++;
    }
}
require __DIR__ . '/includes/header.php';
?>
<h2>À propos</h2>
<p>
    Bienvenue sur <strong><?= NOM_SITE ?></strong>. Ce site web permet de consulter le catalogue
    de notre bibliothèque, de rechercher des livres par titre ou par auteur et de nous contacter.
</p>
<h3>Quelques chiffres</h3>
<ul>
    <li>Nombre de livres : <strong><?= $totalLivres ?></strong></li>
    <li>Nombre total d'exemplaires : <strong><?= $totalExemplaires ?></strong></li>
    <li>Nouveautés : <strong><?= $totalNouveautes ?></strong></li>
</ul>
<p><a href="catalogue.php">Voir le catalogue</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = "Accueil";
$selection = nouveautes($livres);

require __DIR__ . '/includes/header.php';
?>

<h2>Bienvenue à la <?= NOM_SITE ?></h2>
<p><?= SLOGAN ?>. Notre catalogue compte actuellement <?= count($livres) ?> ouvrages.</p>

<h3>Nos nouveautés</h3>
<ul>
    <?php foreach ($selection as $livre): ?>
        <li>
            <a href="livre.php?id=<?= $livre["id"] ?>"><?= e($livre["titre"]) ?></a> — <strong><?= e($livre["auteur"]) ?></strong>
        </li>
    <?php endforeach; ?>
</ul>

<p><a href="catalogue.php">Voir tout le catalogue</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
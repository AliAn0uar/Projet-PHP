<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$livre = $id !== false ? trouverLivre($livres, $id) : null;

if ($livre === null) {
    http_response_code(404);
    $titrePage = "Livre introuvable";
} else {
    $titrePage = $livre["titre"];
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($livre === null): ?>
    <h2>Livre introuvable</h2>
    <p>Ce livre n'existe pas dans le catalogue.</p>
    <p><a href="catalogue.php">Retour au catalogue</a></p>
<?php else: ?>
    <article class="fiche">
        <h2>
            <?= e($livre["titre"]) ?>
            <?php if ($livre["nouveau"]): ?><span class="badge">Nouveau</span><?php endif; ?>
        </h2>
        <p><strong>Auteur :</strong> <?= e($livre["auteur"]) ?></p>
        <p><strong>Catégorie :</strong> <a href="catalogue.php?categorie=<?= urlencode($livre["categorie"]) ?>"><?= e($livre["categorie"]) ?></a></p>
        <p><strong>Année :</strong> <?= $livre["annee"] ?></p>
        <p><strong>Disponibilité :</strong> <?= libelleDisponibilite($livre["exemplaires"]) ?></p>
        <p><a href="catalogue.php">Retour au catalogue</a></p>
    </article>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = "Catalogue";

$toutesCategories = categories($livres);
$categorieChoisie = $_GET["categorie"] ?? "";
$motCle = trim($_GET["q"] ?? "");

if (!in_array($categorieChoisie, $toutesCategories, true)) {
    $categorieChoisie = "";
}

$livresAffiches = $livres;
if ($motCle !== "") {
    $livresAffiches = rechercherLivres($livresAffiches, $motCle);
}

$categoriesAffichees = $categorieChoisie !== "" ? [$categorieChoisie] : $toutesCategories;

require __DIR__ . '/includes/header.php';
?>

<h2>Catalogue</h2>

<form method="get" class="recherche">
    <input type="search" name="q" value="<?= e($motCle) ?>" placeholder="Titre ou auteur...">
    <?php if ($categorieChoisie !== ""): ?>
        <input type="hidden" name="categorie" value="<?= e($categorieChoisie) ?>">
    <?php endif; ?>
    <button type="submit">Rechercher</button>
</form>

<p class="filtres">
    <a href="catalogue.php" class="<?= $categorieChoisie === "" ? "actif" : "" ?>">Toutes</a>
    <?php foreach ($toutesCategories as $categorie): ?>
        <a href="catalogue.php?categorie=<?= urlencode($categorie) ?>"
           class="<?= $categorie === $categorieChoisie ? "actif" : "" ?>"><?= e($categorie) ?></a>
    <?php endforeach; ?>
</p>

<?php if ($motCle !== ""): ?>
    <p><?= count($livresAffiches) ?> résultat(s) pour « <?= e($motCle) ?> » - <a href="catalogue.php">effacer</a></p>
<?php endif; ?>

<?php foreach ($categoriesAffichees as $categorie): ?>
    <?php $livresCategorie = livresParCategorie($livresAffiches, $categorie); ?>
    <?php if (count($livresCategorie) > 0): ?>
        <h3><?= e($categorie) ?></h3>
        <table>
            <thead>
                <tr><th>Titre</th><th>Auteur</th><th>Annee</th><th>Disponibilite</th></tr>
            </thead>
            <tbody>
            <?php foreach ($livresCategorie as $livre): ?>
                <tr>
                    <td>
                        <a href="livre.php?id=<?= $livre["id"] ?>"><?= e($livre["titre"]) ?></a>
                        <?php if ($livre["nouveau"]): ?><span class="badge">Nouveau</span><?php endif; ?>
                    </td>
                    <td><?= e($livre["auteur"]) ?></td>
                    <td><?= $livre["annee"] ?></td>
                    <td><?= libelleDisponibilite($livre["exemplaires"]) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endforeach; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
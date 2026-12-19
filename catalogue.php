<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/requetes.php';

$titrePage = "Catalogue";

$par_page = 5;
$total = compterLivres($pdo);
$nb_pages = ceil($total / $par_page);

if (isset($_GET['page'])) {
    $page = (int) $_GET['page'];
} else {
    $page = 1;
}

if ($page < 1) {
    $page = 1;
}
if ($page > $nb_pages && $nb_pages > 0) {
    $page = $nb_pages;
}

$debut = ($page - 1) * $par_page;
$livres = listerLivres($pdo, $par_page, $debut);

require 'includes/header.php';
?>

<h2>Catalogue</h2>
<p><?= $total ?> livres disponibles</p>

<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Catégorie</th>
            <th>Année</th>
            <th>Exemplaires</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($livres as $livre): ?>
            <tr>
                <td><a href="livre.php?id=<?= $livre['id'] ?>"><?= e($livre['titre']) ?></a></td>
                <td><?= e($livre['auteur']) ?></td>
                <td><?= e($livre['categorie']) ?></td>
                <td><?= $livre['annee'] ?></td>
                <td><?= $livre['exemplaires'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="pagination">
    <?php for ($i = 1; $i <= $nb_pages; $i++): ?>
        <?php if ($i == $page): ?>
            <strong><?= $i ?></strong>
        <?php else: ?>
            <a href="catalogue.php?page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>
</div>

<?php require 'includes/footer.php'; ?>
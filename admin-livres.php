<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/requetes.php';

if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] != 'admin') {
    header('Location: connexion.php');
    exit;
}

$titrePage = "Gestion des livres";
$livres = tousLesLivres($pdo);

require 'includes/header.php';
?>

<h2>Gestion des livres</h2>

<?php if (isset($_GET['message'])): ?>
    <?php if ($_GET['message'] == 'ajoute'): ?>
        <p class="succes">Le livre a été ajouté.</p>
    <?php elseif ($_GET['message'] == 'modifie'): ?>
        <p class="succes">Le livre a été modifié.</p>
    <?php elseif ($_GET['message'] == 'supprime'): ?>
        <p class="succes">Le livre a été supprimé.</p>
    <?php elseif ($_GET['message'] == 'introuvable'): ?>
        <p class="erreur">Ce livre n'existe pas.</p>
    <?php endif; ?>
<?php endif; ?>

<p><a href="livre-ajouter.php">+ Ajouter un livre</a></p>

<table>
    <thead>
        <tr>
            <th>N°</th>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Catégorie</th>
            <th>Exemplaires</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($livres as $livre): ?>
            <tr>
                <td><?= $livre['id'] ?></td>
                <td><?= e($livre['titre']) ?></td>
                <td><?= e($livre['auteur']) ?></td>
                <td><?= e($livre['categorie']) ?></td>
                <td><?= $livre['exemplaires'] ?></td>
                <td>
                    <a href="livre-modifier.php?id=<?= $livre['id'] ?>">Modifier</a> |
                    <a href="livre-supprimer.php?id=<?= $livre['id'] ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><?= count($livres) ?> livre(s).</p>

<?php require 'includes/footer.php'; ?>
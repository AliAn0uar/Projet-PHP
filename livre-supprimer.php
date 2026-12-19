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

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$livre = trouverLivre($pdo, $id);

if (!$livre) {
    header('Location: admin-livres.php?message=introuvable');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit("Erreur CSRF.");
    }

    supprimerLivre($pdo, $id);
    header('Location: admin-livres.php?message=supprime');
    exit;
}

$titrePage = "Supprimer un livre";
$token = tokenCsrf();

require 'includes/header.php';
?>

<h2>Supprimer un livre</h2>

<p>Voulez-vous vraiment supprimer <strong><?= e($livre['titre']) ?></strong> (<?= e($livre['auteur']) ?>) ?</p>
<p>Cette action est définitive.</p>

<form method="post" action="livre-supprimer.php?id=<?= $livre['id'] ?>">
    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
    <button type="submit">Oui, supprimer</button>
    <a href="admin-livres.php">Annuler</a>
</form>

<?php require 'includes/footer.php'; ?>
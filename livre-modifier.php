<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/requetes.php';
require_once 'includes/validation.php';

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

$categories = listerCategories($pdo);
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit("Erreur CSRF.");
    }

    $livre = [
        'titre'        => trim($_POST['titre'] ?? ''),
        'auteur'       => trim($_POST['auteur'] ?? ''),
        'categorie_id' => $_POST['categorie_id'] ?? '',
        'exemplaires'  => trim($_POST['exemplaires'] ?? ''),
        'annee'        => trim($_POST['annee'] ?? ''),
        'nouveau'      => isset($_POST['nouveau']) ? 1 : 0
    ];

    $erreurs = validerLivre($livre, $categories);

    if (empty($erreurs)) {
        modifierLivre($pdo, $id, $livre);
        header('Location: admin-livres.php?message=modifie');
        exit;
    }
}

$titrePage = "Modifier un livre";
$action = "livre-modifier.php?id=" . $id;
$bouton = "Enregistrer";
$token = tokenCsrf();

require 'includes/header.php';
?>

<h2>Modifier un livre</h2>
<?php require 'includes/formulaire-livre.php'; ?>

<?php require 'includes/footer.php'; ?>
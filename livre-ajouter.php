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

$categories = listerCategories($pdo);
$erreurs = [];

$livre = [
    'titre'        => '',
    'auteur'       => '',
    'categorie_id' => '',
    'exemplaires'  => '1',
    'annee'        => '',
    'nouveau'      => 0
];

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
        ajouterLivre($pdo, $livre);
        header('Location: admin-livres.php?message=ajoute');
        exit;
    }
}

$titrePage = "Ajouter un livre";
$action = "livre-ajouter.php";
$bouton = "Ajouter";
$token = tokenCsrf();

require 'includes/header.php';
?>

<h2>Ajouter un livre</h2>
<?php require 'includes/formulaire-livre.php'; ?>

<?php require 'includes/footer.php'; ?>
<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/requetes.php';

if (isset($_SESSION['utilisateur'])) {
    header('Location: index.php');
    exit;
}

$titrePage = "Inscription";
$erreurs = [];
$nom = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit("Erreur CSRF.");
    }

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($nom == '') {
        $erreurs['nom'] = "Le nom est obligatoire.";
    }

    if ($email == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Veuillez entrer une adresse email valide.";
    } elseif (trouverUtilisateurParEmail($pdo, $email)) {
        $erreurs['email'] = "Cette adresse email est déjà utilisée.";
    }

    if (strlen($mot_de_passe) < 6) {
        $erreurs['mot_de_passe'] = "Le mot de passe doit contenir au moins 6 caractères.";
    }

    if ($mot_de_passe !== $confirmation) {
        $erreurs['confirmation'] = "Les deux mots de passe ne correspondent pas.";
    }

    if (empty($erreurs)) {
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        ajouterUtilisateur($pdo, $nom, $email, $hash);
        header('Location: connexion.php?inscrit=1');
        exit;
    }
}

$token = tokenCsrf();

require 'includes/header.php';
?>

<h2>Inscription</h2>

<form method="post" action="inscription.php">
    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

    <p>
        <label for="nom">Nom</label><br>
        <input type="text" id="nom" name="nom" value="<?= e($nom) ?>">
        <?= erreurChamp($erreurs, 'nom') ?>
    </p>

    <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="<?= e($email) ?>">
        <?= erreurChamp($erreurs, 'email') ?>
    </p>

    <p>
        <label for="mot_de_passe">Mot de passe</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe">
        <?= erreurChamp($erreurs, 'mot_de_passe') ?>
    </p>

    <p>
        <label for="confirmation">Confirmer le mot de passe</label><br>
        <input type="password" id="confirmation" name="confirmation">
        <?= erreurChamp($erreurs, 'confirmation') ?>
    </p>

    <p>
        <button type="submit">Créer un compte</button>
    </p>
</form>

<p>Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>

<?php require 'includes/footer.php'; ?>
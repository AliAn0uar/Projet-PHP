<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/requetes.php';

if (isset($_SESSION['utilisateur'])) {
    header('Location: index.php');
    exit;
}

$titrePage = "Connexion";
$erreur = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit("Erreur CSRF.");
    }

    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    $utilisateur = trouverUtilisateurParEmail($pdo, $email);

    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id'    => $utilisateur['id'],
            'nom'   => $utilisateur['nom'],
            'email' => $utilisateur['email'],
            'role'  => $utilisateur['role']
        ];
        header('Location: index.php');
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

$token = tokenCsrf();

require 'includes/header.php';
?>

<h2>Connexion</h2>

<?php if (isset($_GET['inscrit'])): ?>
    <p class="succes">Compte créé avec succès. Vous pouvez vous connecter.</p>
<?php endif; ?>

<?php if ($erreur != ''): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post" action="connexion.php">
    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

    <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="<?= e($email) ?>">
    </p>

    <p>
        <label for="mot_de_passe">Mot de passe</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe">
    </p>

    <p>
        <button type="submit">Se connecter</button>
    </p>
</form>

<p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>

<?php require 'includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';


if (utilisateurConnecte()) {
    header("Location: index.php");
    exit;
}

$email = "";
$erreur = "";

//Verifier
if (isset($_POST['email']) && isset($_POST['mot_de_passe'])) {
    $email = strtolower(champ($_POST['email']));
    $motDePasse = $_POST['mot_de_passe'];

    $utilisateur = trouverUtilisateur($users, $email);

    if ($utilisateur && $motDePasse == $utilisateur['mot_de_passe']) {
        connecter($utilisateur);
        $_SESSION['message'] = "Bonjour " . $utilisateur['nom'] . ", vous êtes connecté !";
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

$titrePage = "Connexion";
require __DIR__ . '/includes/header.php';
?>

<h2>Connexion</h2>

<?php if ($erreur != ""): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post" action="connexion.php">
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="mot_de_passe">Mot de passe :</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <button type="submit">Se connecter</button>
</form>



<?php require __DIR__ . '/includes/footer.php'; ?>
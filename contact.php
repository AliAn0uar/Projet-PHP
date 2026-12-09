<?php
session_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
$titrePage = "Contact";
$erreurs = [];
$nom = "";
$email = "";
$sujet = "";
$message = "";
$envoye = false;
if (isset($_SESSION["envoye"])) {
    $envoye = true;
    unset($_SESSION["envoye"]);
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $sujet = trim($_POST["sujet"] ?? "");
    $message = trim($_POST["message"] ?? "");
    if ($nom === "") {
        $erreurs["nom"] = "Veuillez entrer votre nom.";
    } elseif (strlen($nom) < 2) {
        $erreurs["nom"] = "Le nom doit contenir au moins 2 caractères.";
    }
    if ($email === "") {
        $erreurs["email"] = "Veuillez entrer votre adresse e-mail.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs["email"] = "L'adresse e-mail n'est pas valide.";
    }
    if ($sujet === "") {
        $erreurs["sujet"] = "Veuillez entrer un sujet.";
    }
    if ($message === "") {
        $erreurs["message"] = "Veuillez écrire un message.";
    } elseif (strlen($message) < 10) {
        $erreurs["message"] = "Le message doit contenir au moins 10 caractères.";
    }
    if (empty($erreurs)) {
        if (!is_dir(__DIR__ . "/data")) {
            mkdir(__DIR__ . "/data");
        }
        $fichier = __DIR__ . "/data/messages.csv";
        $nouveauFichier = !file_exists($fichier);
        $fp = fopen($fichier, "a");
        if ($fp) {
            if ($nouveauFichier) {
                fputcsv($fp, ["date", "nom", "email", "sujet", "message"]);
            }
            fputcsv($fp, [date("Y-m-d H:i:s"), $nom, $email, $sujet, $message]);
            fclose($fp);

            $_SESSION["envoye"] = true;
            header("Location: contact.php");
            exit;
        } else {
            $erreurs["global"] = "Erreur lors de l'enregistrement du message.";
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<h2>Contact</h2>
<?php if ($envoye): ?>
    <p class="succes">Votre message a bien été envoyé !</p>
<?php endif; ?>
<?php if (!empty($erreurs["global"])): ?>
    <p class="erreur"><?= e($erreurs["global"]) ?></p>
<?php endif; ?>
<form method="post" action="contact.php">
    <p>
        <label for="nom">Nom :</label><br>
        <input type="text" id="nom" name="nom" value="<?= e($nom) ?>">
        <?php if (isset($erreurs["nom"])): ?>
            <br><span class="erreur"><?= e($erreurs["nom"]) ?></span>
        <?php endif; ?>
    </p>
    <p>
        <label for="email">E-mail :</label><br>
        <input type="email" id="email" name="email" value="<?= e($email) ?>">
        <?php if (isset($erreurs["email"])): ?>
            <br><span class="erreur"><?= e($erreurs["email"]) ?></span>
        <?php endif; ?>
    </p>
    <p>
        <label for="sujet">Sujet :</label><br>
        <input type="text" id="sujet" name="sujet" value="<?= e($sujet) ?>">
        <?php if (isset($erreurs["sujet"])): ?>
            <br><span class="erreur"><?= e($erreurs["sujet"]) ?></span>
        <?php endif; ?>
    </p>
    <p>
        <label for="message">Message :</label><br>
        <textarea id="message" name="message" rows="5"><?= e($message) ?></textarea>
        <?php if (isset($erreurs["message"])): ?>
            <br><span class="erreur"><?= e($erreurs["message"]) ?></span>
        <?php endif; ?>
    </p>
    <p>
        <button type="submit">Envoyer</button>
    </p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
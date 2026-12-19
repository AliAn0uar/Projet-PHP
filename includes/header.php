<?php $page = basename($_SERVER['SCRIPT_NAME']); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage ?? "Accueil") ?> - <?= NOM_SITE ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1><?= NOM_SITE ?></h1>
    <p><?= SLOGAN ?></p>
</header>
<nav>

    <a href="index.php">Accueil</a>
    <a href="catalogue.php">Catalogue</a>
    <a href="contact.php">Contact</a>

    <?php if (isset($_SESSION['utilisateur'])): ?>
        <?php if ($_SESSION['utilisateur']['role'] == 'admin'): ?>
            <a href="admin-livres.php">Gestion</a>
        <?php endif; ?>

        <span>Bonjour <?= e($_SESSION['utilisateur']['nom']) ?></span>

        <form method="post" action="deconnexion.php" style="display:inline;">
            <input type="hidden" name="csrf_token" value="<?= e(tokenCsrf()) ?>">
            <button type="submit">Déconnexion</button>
        </form>
    <?php else: ?>
        <a href="connexion.php">Connexion</a>
        <a href="inscription.php">Inscription</a>
    <?php endif; ?>

</nav>
<main>

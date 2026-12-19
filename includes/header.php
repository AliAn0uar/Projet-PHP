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
    <?php foreach (($menu ?? []) as $lien => $nom): ?>
        <a href="<?= $lien ?>" class="<?= $lien === $page ? 'actif' : '' ?>"><?= e($nom) ?></a>
    <?php endforeach; ?>

    <?php if (isset($_SESSION['utilisateur'])): ?>
        <a href="deconnexion.php">Déconnexion (<?= e($_SESSION['utilisateur']['nom']) ?>)</a>
    <?php else: ?>
        <a href="connexion.php">Connexion</a>
    <?php endif; ?>
</nav>
<main>

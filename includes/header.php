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
</nav>
<main>

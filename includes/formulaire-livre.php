<?php if (!empty($erreurs)): ?>
    <p class="erreur">Veuillez corriger les erreurs ci-dessous.</p>
<?php endif; ?>
<?php
$erreurs = $erreurs ?? [];
$categories = $categories ?? [];
$action = $action ?? '';
$bouton = $bouton ?? 'Enregistrer';
$token = $token ?? '';
$livre = $livre ?? [
    'titre' => '',
    'auteur' => '',
    'categorie_id' => '',
    'exemplaires' => '1',
    'annee' => '',
    'nouveau' => 0
];
?>

<form method="post" action="<?= e($action) ?>">
    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

    <p>
        <label for="titre">Titre</label><br>
        <input type="text" id="titre" name="titre" value="<?= e($livre['titre']) ?>">
        <?= erreurChamp($erreurs, 'titre') ?>
    </p>

    <p>
        <label for="auteur">Auteur</label><br>
        <input type="text" id="auteur" name="auteur" value="<?= e($livre['auteur']) ?>">
        <?= erreurChamp($erreurs, 'auteur') ?>
    </p>

    <p>
        <label for="categorie_id">Catégorie</label><br>
        <select id="categorie_id" name="categorie_id">
            <option value="">-- Choisir --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $livre['categorie_id'] ? 'selected' : '' ?>>
                    <?= e($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?= erreurChamp($erreurs, 'categorie_id') ?>
    </p>

    <p>
        <label for="exemplaires">Exemplaires</label><br>
        <input type="number" id="exemplaires" name="exemplaires" min="0" value="<?= e($livre['exemplaires']) ?>">
        <?= erreurChamp($erreurs, 'exemplaires') ?>
    </p>

    <p>
        <label for="annee">Année (facultatif)</label><br>
        <input type="number" id="annee" name="annee" value="<?= e($livre['annee']) ?>">
        <?= erreurChamp($erreurs, 'annee') ?>
    </p>

    <p>
        <label>
            <input type="checkbox" name="nouveau" value="1" <?= !empty($livre['nouveau']) ? 'checked' : '' ?>>
            Nouveauté
        </label>
    </p>

    <p>
        <button type="submit"><?= e($bouton) ?></button>
        <a href="admin-livres.php">Annuler</a>
    </p>
</form>
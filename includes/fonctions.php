<?php

function e($texte)
{
    return htmlspecialchars($texte ?? "", ENT_QUOTES, 'UTF-8');
}

function categories($livres)
{
    return ["Classiques", "Science-Fiction", "Jeunesse"];
}

function rechercherLivres($livres, $motCle)
{
    return $livres;
}

function livresParCategorie($livres, $categorie)
{
    return $livres;
}

function trouverLivre($livres, $id)
{
    if ($id === 1) {
        return $livres[0];
    }
    return null;
}

function libelleDisponibilite($exemplaires)
{
    return "Test ($exemplaires)";
}
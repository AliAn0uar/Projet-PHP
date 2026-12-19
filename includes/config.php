<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION)) {
    session_start();
}
const NOM_SITE = "Bibliothèque Centrale";
const SLOGAN = "Lire, découvrir et partager";


$menu = [
    "index.php"     => "Accueil",
    "catalogue.php" => "Catalogue",
    "apropos.php"   => "À propos",
    "contact.php"   => "Contact",
];
define('DB_HOST', 'localhost');
define('DB_NAME', 'bibliotheque');
define('DB_USER', 'root');
define('DB_PASS', '');
require_once __DIR__ . '/db.php';
?>
   

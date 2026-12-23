# Journal de bord IA

Notes rapides sur l'utilisation de l'IA et les corrections faites pendant les tests.

1. PDO et MySQL
On a voulu brancher index.php, catalogue.php et livre.php sur la base.
Bug : Cannot redeclare trouverLivre().
Fix : l'ancienne fonction restait dans includes/fonctions.php en plus de requetes.php, on l'a retiree.

2. CRUD livres
Mise en place des 4 pages admin + formulaire-livre.php et validation.php.
Bug : avertissements sur des variables non definies dans formulaire-livre.php.
Fix : valeurs par defaut en haut du fichier, puis tests ajout/modif/suppression.

3. Auth et menu
Creation inscription, connexion, deconnexion avec hash et CSRF.
Bugs :
- connexion refusee a cause d'anciens comptes avec faux hash -> nettoyage et recreation via inscription.php, puis role admin dans phpMyAdmin.
- liens Accueil / Catalogue / Contact partis de header.php -> remis dans le nav.

4. Export et finitions
Compte membre de test, export sql/base.sql, relecture des docs.
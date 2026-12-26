# Projet-PHP
projet de développement web 
# Bibliotheque 

Un site web en PHP et MySQL pour consulter un catalogue de livres et gerer l'inventaire cote admin.

## Equipe
- Ali  — base de donnees, CRUD, authentification et integration generale
- Douaa  — architecture des pages, mise en page, coherence visuelle et tests fonctionnels
- Ghita  — redaction du contenu, organisation de la navigation, relecture et controle qualite

## Fonctionnalites
- Visiteur : accueil, catalogue pagine, fiche livre, inscription, connexion.
- Membre connecte : nom affiche dans le menu, deconnexion.
- Administrateur : acces a admin-livres.php (ajout, modification, suppression avec confirmation).

## Installation (XAMPP)
1. Mettre Projet-PHP dans htdocs/.
2. Creer la base bibliotheque (utf8mb4_unicode_ci) dans phpMyAdmin puis importer sql/base.sql.
3. Verifier les identifiants dans includes/config.php.
4. Ouvrir http://localhost/Projet-PHP/index.php.

## Comptes de test
| Role | Email | Mot de passe |
|---|---|---|
| admin | [admin@biblio.ma] | [admin123] |
| Membre | [usertest@gmail.ma] | [usertest123] |

## Structure de la base de donnees
- categories : id, nom
- livres : id, titre, auteur, categorie_id, annee, exemplaires, nouveau (lien vers categories)
- utilisateurs : id, nom, email, mot_de_passe, role
- messages : table prevue pour le formulaire de contact

## Securite
Requetes preparees PDO, e() pour l'affichage, jetons CSRF, mots de passe haches, verification du role admin. Voir AUDIT.md.

## Usage de l'IA
- Outil : Gemini.
- Usage : debug PDO, passage vers MySQL, structure CRUD, connexion.
- Bugs corriges : doublon trouverLivre() dans fonctions.php, variables par defaut dans formulaire-livre.php, vieux comptes sans vrai hash dans utilisateurs, liens du menu perdus puis remis dans header.php.
- Ce qu'on a retenu : separation dans includes/, requetes preparees, controles dans phpMyAdmin.
Details dans JOURNAL-IA.md.

## Limites et ameliorations
- Brancher contact.php sur la table messages.
- Ajouter recherche et filtre par categorie.
- Ajouter une gestion des categories cote admin.

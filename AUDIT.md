# Audit de securite

Verifications rapides avant rendu.

- SQL : requetes preparees PDO dans includes/requetes.php. OK.
- XSS : sorties passees par e() / htmlspecialchars. OK.
- Mots de passe : password_hash, password_verify, session_regenerate_id(true), message d'erreur generique. OK.
- Acces admin : verification connexion + role admin sur les pages de gestion, redirection sinon. OK.
- POST et CSRF : actions en POST, confirmation avant suppression, jeton csrf_token verifie. OK.
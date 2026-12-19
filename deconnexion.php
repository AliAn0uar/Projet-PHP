<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit("Erreur CSRF.");
    }

    $_SESSION = [];
    session_destroy();
}

header('Location: index.php');
exit;
<?php
require_once 'includes/config.php';

// Démarrage de la session si pas déjà fait
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Destruction de toutes les variables de session
$_SESSION = array();

// Destruction des cookies de session si ils existent
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruction finale de la session
session_destroy();

// Redirection vers la page d'accueil
redirect('index.php');
?>
<?php
/**
 * Configuration de la base de données
 * Module de connexion - 2025
 */

// Paramètres de connexion à la base de données Plesk
define('DB_HOST', 'localhost');
define('DB_NAME', 'nordine-ait-ouaraz_module_connexion3');
define('DB_USER', 'nordine-ait2');
define('DB_PASSWORD', 'nrz92290plesk');
define('DB_CHARSET', 'utf8mb4');

// Fonction de connexion à la base de données
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
}

// Démarrage des sessions si pas déjà fait
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Fonction pour vérifier si un utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Fonction pour vérifier si l'utilisateur connecté est admin
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_login']) && $_SESSION['user_login'] === 'admin';
}

// Fonction pour rediriger
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fonction pour échapper les données pour l'affichage
function escapeHtml($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>
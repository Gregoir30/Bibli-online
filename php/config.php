<?php
session_start();

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bibliotheque_online');

// Connexion à la base de données
function connectDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Vérifier la connexion
    if ($conn->connect_error) {
        die("Échec de la connexion à la base de données: " . $conn->connect_error);
    }
    
    // Définir l'encodage UTF-8
    $conn->set_charset("utf8");
    
    return $conn;
}

// Fonction pour obtenir le nom complet de l'utilisateur
function getNomUtilisateur() {
    if (isset($_SESSION['user_nom']) && isset($_SESSION['user_prenom'])) {
        return $_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom'];
    }
    return 'Invité';
}

// Fonction pour vérifier si l'utilisateur est connecté
function estConnecte() {
    return isset($_SESSION['user_id']);
}

// Fonction pour échapper les données (prévention des injections)
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
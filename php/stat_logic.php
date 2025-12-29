<?php
require_once 'config.php';

// Vérifier si l'utilisateur est administrateur
if (!estConnecte() || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$conn = connectDB();

// Récupérer les statistiques
$stats = [];

// Nombre total de livres
$result = $conn->query("SELECT COUNT(*) as total FROM livres");
$stats['total_livres'] = $result->fetch_assoc()['total'];

// Nombre total d'exemplaires
$result = $conn->query("SELECT SUM(nombre_exemplaire) as total FROM livres");
$stats['total_exemplaires'] = $result->fetch_assoc()['total'] ?: 0;

// Nombre total de lecteurs
$result = $conn->query("SELECT COUNT(*) as total FROM lecteurs");
$stats['total_lecteurs'] = $result->fetch_assoc()['total'];

// Nombre total d'emprunts
$result = $conn->query("SELECT COUNT(*) as total FROM liste_lecture");
$stats['total_emprunts'] = $result->fetch_assoc()['total'];

// Livres les plus populaires (les plus empruntés)
$sql = "SELECT l.*, COUNT(ll.id) as emprunts_count 
        FROM livres l 
        LEFT JOIN liste_lecture ll ON l.id = ll.id_livre 
        GROUP BY l.id 
        ORDER BY emprunts_count DESC, l.titre 
        LIMIT 5";
$result = $conn->query($sql);
$stats['livres_populaires'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['livres_populaires'][] = $row;
}

// Statistiques par maison d'édition
$sql = "SELECT maison_edition, COUNT(*) as count, SUM(nombre_exemplaire) as exemplaires 
        FROM livres 
        GROUP BY maison_edition 
        ORDER BY count DESC";
$result = $conn->query($sql);
$stats['par_edition'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['par_edition'][] = $row;
}

// Derniers emprunts
$sql = "SELECT ll.*, l.titre, lec.prenom, lec.nom 
        FROM liste_lecture ll 
        JOIN livres l ON ll.id_livre = l.id 
        JOIN lecteurs lec ON ll.id_lecteur = lec.id 
        ORDER BY ll.date_emprunt DESC 
        LIMIT 10";
$result = $conn->query($sql);
$stats['derniers_emprunts'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['derniers_emprunts'][] = $row;
}

$conn->close();
?>
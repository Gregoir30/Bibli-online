<?php
require_once 'config.php';

// Vérifier si l'utilisateur est administrateur
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header('HTTP/1.1 403 Forbidden');
    exit('Accès interdit');
}

$conn = connectDB();
$response = ['success' => false, 'message' => ''];

// Récupérer l'action
$action = isset($_GET['action']) ? cleanInput($_GET['action']) : '';

try {
    switch ($action) {
        case 'get_all':
            // Récupérer tous les livres
            $sql = "SELECT * FROM livres ORDER BY titre";
            $result = $conn->query($sql);
            
            $books = [];
            while ($row = $result->fetch_assoc()) {
                $books[] = $row;
            }
            
            $response = [
                'success' => true,
                'data' => $books
            ];
            break;
            
        case 'get':
            // Récupérer un livre spécifique
            if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
                throw new Exception('ID de livre invalide');
            }
            
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("SELECT * FROM livres WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                throw new Exception('Livre non trouvé');
            }
            
            $response = [
                'success' => true,
                'data' => $result->fetch_assoc()
            ];
            $stmt->close();
            break;
            
        case 'add':
            // Ajouter un nouveau livre
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Méthode non autorisée');
            }
            
            $titre = cleanInput($_POST['titre']);
            $auteur = cleanInput($_POST['auteur']);
            $description = cleanInput($_POST['description']);
            $maison_edition = cleanInput($_POST['maison_edition']);
            $nombre_exemplaire = intval($_POST['nombre_exemplaire']);
            
            // Validation
            if (empty($titre) || empty($auteur)) {
                throw new Exception('Le titre et l\'auteur sont obligatoires');
            }
            
            if ($nombre_exemplaire < 0) {
                throw new Exception('Le nombre d\'exemplaires doit être positif');
            }
            
            $stmt = $conn->prepare("INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $titre, $auteur, $description, $maison_edition, $nombre_exemplaire);
            
            if ($stmt->execute()) {
                $response = [
                    'success' => true,
                    'message' => 'Livre ajouté avec succès',
                    'id' => $conn->insert_id
                ];
            } else {
                throw new Exception('Erreur lors de l\'ajout du livre: ' . $stmt->error);
            }
            $stmt->close();
            break;
            
        case 'update':
            // Mettre à jour un livre
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Méthode non autorisée');
            }
            
            if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
                throw new Exception('ID de livre invalide');
            }
            
            $id = intval($_POST['id']);
            $titre = cleanInput($_POST['titre']);
            $auteur = cleanInput($_POST['auteur']);
            $description = cleanInput($_POST['description']);
            $maison_edition = cleanInput($_POST['maison_edition']);
            $nombre_exemplaire = intval($_POST['nombre_exemplaire']);
            
            // Validation
            if (empty($titre) || empty($auteur)) {
                throw new Exception('Le titre et l\'auteur sont obligatoires');
            }
            
            if ($nombre_exemplaire < 0) {
                throw new Exception('Le nombre d\'exemplaires doit être positif');
            }
            
            // Vérifier si le livre existe
            $check_stmt = $conn->prepare("SELECT id FROM livres WHERE id = ?");
            $check_stmt->bind_param("i", $id);
            $check_stmt->execute();
            $check_stmt->store_result();
            
            if ($check_stmt->num_rows === 0) {
                $check_stmt->close();
                throw new Exception('Livre non trouvé');
            }
            $check_stmt->close();
            
            // Mettre à jour
            $stmt = $conn->prepare("UPDATE livres SET titre = ?, auteur = ?, description = ?, maison_edition = ?, nombre_exemplaire = ? WHERE id = ?");
            $stmt->bind_param("ssssii", $titre, $auteur, $description, $maison_edition, $nombre_exemplaire, $id);
            
            if ($stmt->execute()) {
                $response = [
                    'success' => true,
                    'message' => 'Livre mis à jour avec succès'
                ];
            } else {
                throw new Exception('Erreur lors de la mise à jour: ' . $stmt->error);
            }
            $stmt->close();
            break;
            
        case 'delete':
            // Supprimer un livre
            if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
                throw new Exception('ID de livre invalide');
            }
            
            $id = intval($_GET['id']);
            
            // Vérifier si le livre existe
            $check_stmt = $conn->prepare("SELECT id FROM livres WHERE id = ?");
            $check_stmt->bind_param("i", $id);
            $check_stmt->execute();
            $check_stmt->store_result();
            
            if ($check_stmt->num_rows === 0) {
                $check_stmt->close();
                throw new Exception('Livre non trouvé');
            }
            $check_stmt->close();
            
            // Supprimer les références dans la liste de lecture
            $delete_refs = $conn->prepare("DELETE FROM liste_lecture WHERE id_livre = ?");
            $delete_refs->bind_param("i", $id);
            $delete_refs->execute();
            $delete_refs->close();
            
            // Supprimer le livre
            $stmt = $conn->prepare("DELETE FROM livres WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $response = [
                    'success' => true,
                    'message' => 'Livre supprimé avec succès'
                ];
            } else {
                throw new Exception('Erreur lors de la suppression: ' . $stmt->error);
            }
            $stmt->close();
            break;
            
        case 'search':
            // Rechercher des livres
            $query = isset($_GET['q']) ? cleanInput($_GET['q']) : '';
            $searchType = isset($_GET['type']) ? cleanInput($_GET['type']) : 'all';
            
            if (empty($query)) {
                // Si la recherche est vide, retourner tous les livres
                $sql = "SELECT * FROM livres ORDER BY titre LIMIT 50";
                $result = $conn->query($sql);
            } else {
                switch ($searchType) {
                    case 'titre':
                        $sql = "SELECT * FROM livres WHERE titre LIKE ? ORDER BY titre";
                        $param = "%$query%";
                        break;
                    case 'auteur':
                        $sql = "SELECT * FROM livres WHERE auteur LIKE ? ORDER BY auteur";
                        $param = "%$query%";
                        break;
                    case 'edition':
                        $sql = "SELECT * FROM livres WHERE maison_edition LIKE ? ORDER BY maison_edition";
                        $param = "%$query%";
                        break;
                    case 'all':
                    default:
                        $sql = "SELECT * FROM livres WHERE titre LIKE ? OR auteur LIKE ? OR maison_edition LIKE ? ORDER BY titre";
                        $param = "%$query%";
                        break;
                }
                
                $stmt = $conn->prepare($sql);
                
                if ($searchType == 'all') {
                    $stmt->bind_param("sss", $param, $param, $param);
                } else {
                    $stmt->bind_param("s", $param);
                }
                
                $stmt->execute();
                $result = $stmt->get_result();
            }
            
            $books = [];
            while ($row = $result->fetch_assoc()) {
                $books[] = $row;
            }
            
            $response = [
                'success' => true,
                'data' => $books,
                'count' => count($books)
            ];
            
            if (isset($stmt)) {
                $stmt->close();
            }
            break;
            
        default:
            throw new Exception('Action non reconnue');
    }
    
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
}

// Retourner la réponse en JSON
header('Content-Type: application/json');
echo json_encode($response);

$conn->close();
?>
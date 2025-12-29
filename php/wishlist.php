<?php
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!estConnecte()) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
        // Réponse AJAX
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Vous devez être connecté']);
        exit();
    } else {
        // Redirection normale
        header('Location: ../login.php');
        exit();
    }
}

$user_id = $_SESSION['user_id'];
$action = isset($_GET['action']) ? cleanInput($_GET['action']) : '';
$conn = connectDB();

// Déterminer le type de réponse
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest';

function sendResponse($success, $message, $redirect = null) {
    global $isAjax;

    if ($isAjax) {
        header('Content-Type: application/json');
        $response = ['success' => $success, 'message' => $message];
        if ($redirect) {
            $response['redirect'] = $redirect;
        }
        echo json_encode($response);
        exit();
    } else {
        // Encoder le message pour l'URL
        $message_param = urlencode($message);
        $status_param = $success ? 'success' : 'error';

        // Construire l'URL de redirection avec paramètres
        if ($redirect) {
            $redirect_url = $redirect . (strpos($redirect, '?') === false ? '?' : '&');
        } else {
            $redirect_url = ($_SERVER['HTTP_REFERER'] ?? '../index.php') . (strpos($_SERVER['HTTP_REFERER'] ?? '', '?') === false ? '?' : '&');
        }

        $redirect_url .= "status={$status_param}&message={$message_param}";

        header('Location: ' . $redirect_url);
        exit();
    }
}


switch ($action) {
    case 'add':
        // Ajouter un livre à la liste de lecture
        if (!isset($_GET['book_id']) || !is_numeric($_GET['book_id'])) {
            sendResponse(false, 'ID de livre invalide');
        }
        
        $book_id = intval($_GET['book_id']);
        
        // Vérifier si le livre existe et est disponible
        $check_book = $conn->prepare("SELECT id, titre, nombre_exemplaire FROM livres WHERE id = ?");
        $check_book->bind_param("i", $book_id);
        $check_book->execute();
        $check_book->store_result();
        
        if ($check_book->num_rows === 0) {
            $check_book->close();
            sendResponse(false, 'Livre non trouvé');
        }
        
        $check_book->bind_result($bookId, $bookTitle, $exemplaires);
        $check_book->fetch();
        $check_book->close();
        
        // Vérifier la disponibilité
        if ($exemplaires <= 0) {
            sendResponse(false, "Le livre '$bookTitle' n'est plus disponible");
        }
        
        // Vérifier si le livre est déjà dans la liste de l'utilisateur avec une date de retour NULL
        $check_wishlist = $conn->prepare("SELECT id FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ? AND date_retour IS NULL");
        $check_wishlist->bind_param("ii", $book_id, $user_id);
        $check_wishlist->execute();
        $check_wishlist->store_result();
        
        if ($check_wishlist->num_rows > 0) {
            $check_wishlist->close();
            sendResponse(false, "Le livre '$bookTitle' est déjà dans votre liste d'emprunts en cours.", '../wishlist.php');
        }
        $check_wishlist->close();
        
        // Ajouter à la liste en marquant l'emprunt comme actif (date_retour est NULL)
        $stmt = $conn->prepare("INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) VALUES (?, ?, CURDATE(), NULL)");
        $stmt->bind_param("ii", $book_id, $user_id);
        
        if ($stmt->execute()) {
            // Décrémenter le nombre d'exemplaires disponibles
            $update_stmt = $conn->prepare("UPDATE livres SET nombre_exemplaire = nombre_exemplaire - 1 WHERE id = ? AND nombre_exemplaire > 0");
            $update_stmt->bind_param("i", $book_id);
            $update_stmt->execute();
            $update_stmt->close();
            
            sendResponse(true, "Livre '$bookTitle' ajouté à votre liste", '../wishlist.php');
        } else {
            sendResponse(false, 'Erreur lors de l\'ajout');
        }
        $stmt->close();
        break;
        
    case 'remove':
        // Logique pour marquer un livre comme 'rendu' au lieu de le supprimer
        $book_id = null;
        $book_title = '';

        if (isset($_GET['item_id']) && is_numeric($_GET['item_id'])) {
            $item_id = intval($_GET['item_id']);
            
            // Récupérer l'ID et le titre du livre
            $get_book = $conn->prepare("SELECT ll.id_livre, l.titre FROM liste_lecture ll JOIN livres l ON ll.id_livre = l.id WHERE ll.id = ? AND ll.id_lecteur = ?");
            $get_book->bind_param("ii", $item_id, $user_id);
            $get_book->execute();
            $get_book->bind_result($book_id, $book_title);
            $get_book->fetch();
            $get_book->close();

        } elseif (isset($_GET['book_id']) && is_numeric($_GET['book_id'])) {
            $book_id = intval($_GET['book_id']);

            // Récupérer le titre du livre
            $get_title = $conn->prepare("SELECT titre FROM livres WHERE id = ?");
            $get_title->bind_param("i", $book_id);
            $get_title->execute();
            $get_title->bind_result($book_title);
            $get_title->fetch();
            $get_title->close();
        }

        if ($book_id) {
            // Marquer le livre comme rendu en mettant à jour la date de retour
            $stmt = $conn->prepare("UPDATE liste_lecture SET date_retour = CURDATE() WHERE id_livre = ? AND id_lecteur = ? AND date_retour IS NULL");
            $stmt->bind_param("ii", $book_id, $user_id);

            if ($stmt->execute() && $stmt->affected_rows > 0) {
                // Incrémenter le nombre d'exemplaires disponibles
                $update_stmt = $conn->prepare("UPDATE livres SET nombre_exemplaire = nombre_exemplaire + 1 WHERE id = ?");
                $update_stmt->bind_param("i", $book_id);
                $update_stmt->execute();
                $update_stmt->close();
                
                sendResponse(true, "Livre '$book_title' marqué comme rendu.", '../wishlist.php');
            } else {
                sendResponse(false, 'Impossible de marquer le livre comme rendu. Peut-être a-t-il déjà été retourné.');
            }
            $stmt->close();
        } else {
            sendResponse(false, 'Paramètre invalide ou livre non trouvé.');
        }
        break;
        
    case 'clear':
        // Vider toute la liste de lecture (ne fait que marquer les livres comme rendus)
        if (isset($_GET['confirm']) && $_GET['confirm'] == 'true') {
            // Récupérer tous les livres de la liste pour mettre à jour les stocks
            $get_books = $conn->prepare("SELECT id_livre FROM liste_lecture WHERE id_lecteur = ? AND date_retour IS NULL");
            $get_books->bind_param("i", $user_id);
            $get_books->execute();
            $result = $get_books->get_result();
            
            $book_ids = [];
            while ($row = $result->fetch_assoc()) {
                $book_ids[] = $row['id_livre'];
            }
            $get_books->close();
            
            // Marquer tous les livres comme rendus
            $stmt = $conn->prepare("UPDATE liste_lecture SET date_retour = CURDATE() WHERE id_lecteur = ? AND date_retour IS NULL");
            $stmt->bind_param("i", $user_id);
            
            if ($stmt->execute()) {
                // Remettre à jour les stocks pour tous les livres
                if (!empty($book_ids)) {
                    $update_query = "UPDATE livres SET nombre_exemplaire = nombre_exemplaire + 1 WHERE id IN (" . implode(',', array_fill(0, count($book_ids), '?')) . ")";
                    $update_stmt = $conn->prepare($update_query);
                    $types = str_repeat('i', count($book_ids));
                    $update_stmt->bind_param($types, ...$book_ids);
                    $update_stmt->execute();
                    $update_stmt->close();
                }
                
                sendResponse(true, 'Tous vos livres ont été marqués comme rendus.', '../wishlist.php');
            } else {
                sendResponse(false, 'Erreur lors du marquage des livres.');
            }
            $stmt->close();
        } else {
            sendResponse(false, 'Confirmation requise');
        }
        break;
        
    case 'get':
        // Récupérer la liste de lecture (pour AJAX)
        $sql = "SELECT l.*, ll.id as wishlist_id, ll.date_emprunt, ll.date_retour 
                FROM liste_lecture ll 
                JOIN livres l ON ll.id_livre = l.id 
                WHERE ll.id_lecteur = ? 
                ORDER BY ll.date_emprunt DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $books = [];
        while ($row = $result->fetch_assoc()) {
            $books[] = $row;
        }
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $books,
            'count' => count($books)
        ]);
        $stmt->close();
        break;
        
    default:
        sendResponse(false, 'Action non reconnue');
        break;
}

$conn->close();
?>
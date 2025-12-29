<?php
require_once 'config.php';

// Vérifier si l'utilisateur est administrateur
if (!estConnecte() || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$conn = connectDB();
$message = '';

// Créer le dossier d'upload s'il n'existe pas
$uploadDir = '../uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Gestion des actions CRUD
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? cleanInput($_POST['action']) : '';
    
    switch ($action) {
        case 'add':
            // Ajouter un livre
            $titre = cleanInput($_POST['titre']);
            $auteur = cleanInput($_POST['auteur']);
            $description = cleanInput($_POST['description']);
            $maison_edition = cleanInput($_POST['maison_edition']);
            $nombre_exemplaire = intval($_POST['nombre_exemplaire']);
            $image = '';
            
            // Gestion de l'upload d'image
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imageName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $imageName;
                
                // Vérifier le type de fichier
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($imageFileType, $allowedTypes)) {
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                        $image = 'uploads/' . $imageName;
                    }
                }
            }
            
            $stmt = $conn->prepare("INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssis", $titre, $auteur, $description, $maison_edition, $nombre_exemplaire, $image);
            
            if ($stmt->execute()) {
                $message = '<div class="success">Livre ajouté avec succès!</div>';
            } else {
                $message = '<div class="error">Erreur lors de l\'ajout du livre: ' . $stmt->error . '</div>';
            }
            $stmt->close();
            break;
            
        case 'edit':
            // Modifier un livre
            $id = intval($_POST['id']);
            $titre = cleanInput($_POST['titre']);
            $auteur = cleanInput($_POST['auteur']);
            $description = cleanInput($_POST['description']);
            $maison_edition = cleanInput($_POST['maison_edition']);
            $nombre_exemplaire = intval($_POST['nombre_exemplaire']);
            $image = '';
            
            // Vérifier si une nouvelle image est uploadée
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imageName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $imageName;
                
                // Vérifier le type de fichier
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($imageFileType, $allowedTypes)) {
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                        $image = 'uploads/' . $imageName;
                    }
                }
            }
            
            // Si une nouvelle image est uploadée, mettre à jour l'image
            if (!empty($image)) {
                $stmt = $conn->prepare("UPDATE livres SET titre = ?, auteur = ?, description = ?, maison_edition = ?, nombre_exemplaire = ?, image = ? WHERE id = ?");
                $stmt->bind_param("ssssisi", $titre, $auteur, $description, $maison_edition, $nombre_exemplaire, $image, $id);
            } else {
                $stmt = $conn->prepare("UPDATE livres SET titre = ?, auteur = ?, description = ?, maison_edition = ?, nombre_exemplaire = ? WHERE id = ?");
                $stmt->bind_param("ssssii", $titre, $auteur, $description, $maison_edition, $nombre_exemplaire, $id);
            }
            
            if ($stmt->execute()) {
                $message = '<div class="success">Livre modifié avec succès!</div>';
            } else {
                $message = '<div class="error">Erreur lors de la modification du livre: ' . $stmt->error . '</div>';
            }
            $stmt->close();
            break;
            
        case 'delete':
            // Supprimer un livre
            if (isset($_POST['id']) && is_numeric($_POST['id'])) {
                $id = intval($_POST['id']);
                
                // Récupérer l'image pour la supprimer du serveur
                $stmt = $conn->prepare("SELECT image FROM livres WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $stmt->bind_result($oldImage);
                $stmt->fetch();
                $stmt->close();
                
                // Supprimer l'image du serveur si elle existe
                if (!empty($oldImage) && file_exists('../' . $oldImage)) {
                    unlink('../' . $oldImage);
                }
                
                // Supprimer le livre de la base de données
                $stmt = $conn->prepare("DELETE FROM livres WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $message = '<div class="success">Livre supprimé avec succès!</div>';
                } else {
                    $message = '<div class="error">Erreur lors de la suppression du livre: ' . $stmt->error . '</div>';
                }
                $stmt->close();
            }
            break;
        case 'update_role':
            if (isset($_POST['user_id'], $_POST['role'])) {
                $user_id = intval($_POST['user_id']);
                $role = cleanInput($_POST['role']);

                if (in_array($role, ['user', 'admin'])) {
                    $stmt = $conn->prepare("UPDATE lecteurs SET role = ? WHERE id = ?");
                    $stmt->bind_param("si", $role, $user_id);

                    if ($stmt->execute()) {
                        $message = '<div class="success">Rôle mis à jour avec succès!</div>';
                    } else {
                        $message = '<div class="error">Erreur lors de la mise à jour du rôle: ' . $stmt->error . '</div>';
                    }
                    $stmt->close();
                } else {
                    $message = '<div class="error">Rôle non valide.</div>';
                }
            }
            break;
    }
}

// Récupérer tous les livres
$sql = "SELECT * FROM livres ORDER BY titre";
$result = $conn->query($sql);

// Récupérer tous les lecteurs
$sql_lecteurs = "SELECT id, nom, prenom, email, date_inscription, role FROM lecteurs ORDER BY nom";
$lecteurs_result = $conn->query($sql_lecteurs);
?>
<?php
require_once 'php/config.php';
// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = connectDB();

// Récupérer les livres de la liste de lecture de l'utilisateur
$sql = "SELECT l.*, ll.id as wishlist_id, ll.date_emprunt 
        FROM liste_lecture ll 
        JOIN livres l ON ll.id_livre = l.id 
        WHERE ll.id_lecteur = ? 
        ORDER BY ll.date_emprunt DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Liste de Lecture - Bibliothèque</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/wishlist.css">
</head>
<body>
    <?php include 'php/header.php'; ?>

    <main>
        <div class="container">
            <div class="wishlist-header">
                <h1><i class="fas fa-bookmark"></i> Ma liste de lecture</h1>
                <p class="results-count">Vous avez <?php echo $result->num_rows; ?> livre(s) dans votre liste</p>
            </div>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="wishlist-items">
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="wishlist-item">
                            <div class="wishlist-item-info">
                                <h3><?php echo htmlspecialchars($row['titre']); ?></h3>
                                <p><strong>Auteur :</strong> <?php echo htmlspecialchars($row['auteur']); ?></p>
                                <p><strong>Éditeur :</strong> <?php echo htmlspecialchars($row['maison_edition']); ?></p>
                                <p><strong>Ajouté le :</strong> <?php echo date('d/m/Y', strtotime($row['date_emprunt'])); ?></p>
                            </div>
                            <div class="wishlist-item-actions">
                                <a href="details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                <a href="php/wishlist.php?action=remove&item_id=<?php echo $row['wishlist_id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Êtes-vous sûr de vouloir retirer ce livre de votre liste ?')">
                                    <i class="fas fa-trash"></i> Retirer
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-wishlist">
                    <i class="fas fa-bookmark"></i>
                    <h2>Votre liste de lecture est vide</h2>
                    <p>Commencez à explorer notre collection et ajoutez des livres à votre liste !</p>
                    <a href="index.php" class="btn btn-primary">Explorer la bibliothèque</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'php/footer.php'; ?>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
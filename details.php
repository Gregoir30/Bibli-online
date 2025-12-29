<?php
require_once 'php/config.php';

// Vérifier si l'ID du livre est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$book_id = intval($_GET['id']);
$conn = connectDB();

// Récupérer les informations du livre
$sql = "SELECT * FROM livres WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit();
}

$book = $result->fetch_assoc();

// Vérifier si l'utilisateur connecté a emprunté ce livre
$user_loan = null;
$in_wishlist = false;

if (estConnecte()) {
    $user_id = intval($_SESSION['user_id']);

    // Vérifier s'il y a un emprunt en cours pour ce livre par cet utilisateur
    $loan_sql = "
        SELECT date_emprunt 
        FROM liste_lecture 
        WHERE id_livre = ? 
          AND id_lecteur = ? 
          AND date_retour IS NULL 
        LIMIT 1
    ";

    $loan_stmt = $conn->prepare($loan_sql);
    $loan_stmt->bind_param("ii", $book_id, $user_id);
    $loan_stmt->execute();
    $loan_result = $loan_stmt->get_result();

    if ($loan_result && $loan_result->num_rows > 0) {
        $user_loan = $loan_result->fetch_assoc();
        $in_wishlist = true; // Si un emprunt est en cours, le livre est dans la liste
    }

    $loan_stmt->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['titre']); ?> - Bibliothèque D-CLIC</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/details_styles.css">
</head>
<body>
    <?php include 'php/header.php'; ?>

    <main class="book-details-page">
        <div class="container">
            <div class="details-container">
                <div class="details-cover">
                    <?php if (!empty($book['image']) && file_exists($book['image'])): ?>
                        <img src="<?php echo htmlspecialchars($book['image']); ?>" alt="Couverture de <?php echo htmlspecialchars($book['titre']); ?>">
                    <?php else: ?>
                        <i class="fas fa-book"></i>
                    <?php endif; ?>
                </div>
                <div class="details-info">
                    <h1><?php echo htmlspecialchars($book['titre']); ?></h1>
                    <div class="details-meta">
                        <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($book['auteur']); ?></span>
                        <span><i class="fas fa-building"></i> <?php echo htmlspecialchars($book['maison_edition']); ?></span>
                        <span><i class="fas fa-copy"></i> <?php echo $book['nombre_exemplaire']; ?> exemplaire(s) disponible(s)</span>
                    </div>
                    <div class="details-description">
                        <h3><i class="fas fa-align-left"></i> Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                    </div>

                    <?php if ($user_loan): ?>
                        <div class="user-loan-info">
                            <p>
                                <i class="fas fa-info-circle"></i>
                                Vous avez emprunté ce livre le <strong><?php echo date('d/m/Y', strtotime($user_loan['date_emprunt'])); ?></strong>.
                            </p>
                            <p>
                                <i class="fas fa-calendar-check"></i>
                                Vous devez le rendre avant le <strong><?php echo date('d/m/Y', strtotime($user_loan['date_emprunt'] . ' +14 days')); ?></strong>.
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="details-actions">
                        <a href="results.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour à la recherche
                        </a>
                        <?php if (estConnecte()): ?>
                            <?php if ($in_wishlist): ?>
                                <a href="php/wishlist.php?action=remove&book_id=<?php echo $book['id']; ?>" class="btn btn-danger">
                                    <i class="fas fa-undo"></i> Rendre le livre
                                </a>
                            <?php else: ?>
                                <a href="php/wishlist.php?action=add&book_id=<?php echo $book['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-bookmark"></i> Ajouter à ma liste
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-primary" onclick="alert('Veuillez vous connecter pour ajouter des livres à votre liste.')">
                                <i class="fas fa-bookmark"></i> Ajouter à ma liste
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'php/footer.php'; ?>

    <script src="js/details.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
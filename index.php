<?php
require_once 'php/config.php';
$db = connectDB();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque en ligne</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home.css">
</head>
<body>
    <?php include 'php/header.php'; ?>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1>Bienvenue à la Bibliothèque D-CLIC</h1>
                    <p>Découvrez notre vaste collection de livres numériques. Recherchez, explorez et créez votre liste de lecture personnalisée.</p>
                    <div class="hero-buttons">
                        <a href="results.php" class="btn btn-primary">Explorer la bibliothèque</a>
                        <a href="wishlist.php" class="btn btn-secondary">Ma liste de lecture</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="assets/images/hero.jpg" alt="Illustration de livres">
                </div>
            </div>
        </section>

        <!-- Section de présentation -->
        <section class="presentation">
            <div class="container">
                <h2><i class="fas fa-info-circle"></i> À propos de notre bibliothèque</h2>
                <div class="features">
                    <div class="feature">
                        <i class="fas fa-book-reader"></i>
                        <h3>Collection variée</h3>
                        <p>Accédez à des milliers de livres couvrant tous les genres littéraires.</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-search-plus"></i>
                        <h3>Recherche avancée</h3>
                        <p>Trouvez facilement le livre que vous cherchez avec notre moteur de recherche.</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-list-check"></i>
                        <h3>Liste personnelle</h3>
                        <p>Créez et gérez votre propre liste de lecture pour ne rien oublier.</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-mobile-alt"></i>
                        <h3>Accessible partout</h3>
                        <p>Consultez notre bibliothèque depuis n'importe quel appareil.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section livres récents -->
        <section class="popular-books">
            <div class="container">
                <h2><i class="fas fa-book"></i> Livres récemment ajoutés</h2>
                <div class="books-grid">
                    <?php
                    // Connexion à la base de données
                    $conn = connectDB();
                    
                    // Récupérer les 4 derniers livres ajoutés
                    $sql = "SELECT * FROM livres ORDER BY date_ajout DESC LIMIT 4";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<div class="book-card">';
                            echo '<div class="book-cover">';
                            echo '<i class="fas fa-book"></i>';
                            echo '</div>';
                            echo '<div class="book-info">';
                            echo '<h3 class="book-title">' . htmlspecialchars($row['titre']) . '</h3>';
                            echo '<p class="book-author">' . htmlspecialchars($row['auteur']) . '</p>';
                            echo '<div class="book-meta">';
                            echo '<span>' . htmlspecialchars($row['maison_edition']) . '</span>';
                            echo '<span>' . $row['nombre_exemplaire'] . ' exemplaire(s)</span>';
                            echo '</div>';
                            echo '<div class="book-actions">';
                            echo '<a href="details.php?id=' . $row['id'] . '" class="btn btn-primary">';
                            echo '<i class="fas fa-eye"></i> Détails';
                            echo '</a>';
                            if (estConnecte()) {
                                echo '<a href="php/wishlist.php?action=add&book_id=' . $row['id'] . '" class="btn btn-secondary" onclick="return confirm(\'Ajouter ce livre à votre liste de lecture ?\')">';
                                echo '<i class="fas fa-bookmark"></i> Ajouter';
                                echo '</a>';
                            }
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="no-results">';
                        echo '<i class="fas fa-book"></i>';
                        echo '<p>Aucun livre disponible pour le moment.</p>';
                        echo '</div>';
                    }
                    
                    $conn->close();
                    ?>
                </div>
            </div>
        </section>
    </main>

    <?php include 'php/footer.php'; ?>

    <script src="js/script.js"></script>
    <script src="js/search.js"></script>
</body>
</html>
<?php
require_once 'php/config.php';
$db = connectDB();

// Récupérer les paramètres de recherche
$query = isset($_GET['query']) ? cleanInput($_GET['query']) : '';
$searchType = isset($_GET['searchType']) ? cleanInput($_GET['searchType']) : 'all';

// Connexion à la base de données
$conn = connectDB();

// Construire la requête de recherche
$whereClause = '';
$params = [];
$types = '';

if (!empty($query)) {
    switch ($searchType) {
        case 'titre':
            $whereClause = "WHERE titre LIKE ?";
            $params[] = "%$query%";
            $types = 's';
            break;
        case 'auteur':
            $whereClause = "WHERE auteur LIKE ?";
            $params[] = "%$query%";
            $types = 's';
            break;
        case 'edition':
            $whereClause = "WHERE maison_edition LIKE ?";
            $params[] = "%$query%";
            $types = 's';
            break;
        case 'all':
        default:
            $whereClause = "WHERE titre LIKE ? OR auteur LIKE ? OR maison_edition LIKE ? OR description LIKE ?";
            $params = ["%$query%", "%$query%", "%$query%", "%$query%"];
            $types = 'ssss';
            break;
    }
}

// Récupérer les résultats
if (!empty($params)) {
    $sql = "SELECT * FROM livres $whereClause ORDER BY titre";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Si pas de recherche, afficher tous les livres
    $sql = "SELECT * FROM livres ORDER BY titre";
    $result = $conn->query($sql);
}
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Résultats de recherche - Bibliothèque D-CLIC</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Styles spécifiques pour les résultats */
    .results-header {
        background: wheat;
        color: black;
        padding: 40px 0;
        text-align: center;
    }

    .results-header h1 {
        margin-bottom: 15px;
        font-size: 2.5rem;
    }

    .search-info {
        font-size: 1.1rem;
        margin-top: 15px;
        /* background: rgba(255, 255, 255, 0.1); */
        padding: 10px 20px;
        border-radius: 8px;
        display: inline-block;
    }

    .results-container {
        padding: 40px 0;
        background-color: #f5f7fa;
        min-height: 60vh;
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }

    .book-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }



    .book-cover i {
        font-size: 5rem;
        color: white;
        opacity: 0.9;
    }

    .availability-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
        color: white;
    }

    .available {
        background-color: #2ecc71;
    }

    .low-stock {
        background-color: #f39c12;
    }

    .out-of-stock {
        background-color: #e74c3c;
    }

    .book-info {
        padding: 20px;
    }

    .book-title {
        font-size: 1.2rem;
        color: #2c3e50;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .book-author {
        color: #7f8c8d;
        font-style: italic;
        margin-bottom: 15px;
    }

    .book-meta {
        display: flex;
        justify-content: space-between;
        color: #95a5a6;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }

    .book-actions {
        display: flex;
        gap: 10px;
    }

    .no-results {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .no-results i {
        font-size: 4rem;
        color: #bdc3c7;
        margin-bottom: 20px;
    }

    .no-results h3 {
        color: #2c3e50;
        margin-bottom: 15px;
    }

    .back-to-search {
        margin-top: 20px;
    }

    /* Recherche dans la page de résultats */
    .search-box-results {
        background: rgba(255, 255, 255, 0.1);
        padding: 20px;
        border-radius: 10px;
        margin: 30px auto;
        max-width: 800px;
    }

    .search-box-results form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-box-results input {
        flex: 1;
        min-width: 200px;
        padding: 12px 15px;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
    }

    .search-box-results .search-options {
        display: flex;
        gap: 15px;
        margin-top: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .search-box-results label {
        display: flex;
        align-items: center;
        gap: 5px;
        color: white;
        cursor: pointer;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 40px;
        gap: 10px;
    }

    .pagination a {
        padding: 10px 15px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 6px;
        text-decoration: none;
        color: #2c3e50;
        transition: all 0.3s;
    }

    .pagination a:hover {
        background: #3498db;
        color: white;
        border-color: #3498db;
    }

    .pagination .active {
        background: #3498db;
        color: white;
        border-color: #3498db;
    }
</style>
</head>

<?php include 'php/header.php'; ?>


<div class="results-header">
    <div class="container">
        <h1><i class="fas fa-search"></i> Résultats de recherche</h1>

        <!-- Barre de recherche dans la page de résultats -->
        <div class="search-box-results">
            <form action="results.php" method="GET">
                <input type="text" name="query" value="<?php echo htmlspecialchars($query); ?>"
                    placeholder="Rechercher un livre..." required>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Rechercher
                </button>
                <div class="search-options">
                    <label>
                        <input type="radio" name="searchType" value="all"
                            <?php echo ($searchType == 'all') ? 'checked' : ''; ?>> Tous
                    </label>
                    <label>
                        <input type="radio" name="searchType" value="titre"
                            <?php echo ($searchType == 'titre') ? 'checked' : ''; ?>> Titre
                    </label>
                    <label>
                        <input type="radio" name="searchType" value="auteur"
                            <?php echo ($searchType == 'auteur') ? 'checked' : ''; ?>> Auteur
                    </label>
                    <label>
                        <input type="radio" name="searchType" value="edition"
                            <?php echo ($searchType == 'edition') ? 'checked' : ''; ?>> Édition
                    </label>
                </div>
            </form>
        </div>

        <?php if (!empty($query)): ?>
            <div class="search-info">
                Recherche pour : "<strong><?php echo htmlspecialchars($query); ?></strong>"
                <?php if ($searchType != 'all'): ?>
                    (par <?php echo $searchType; ?>)
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<main class="results-container">
    <div class="container">
        <?php if (!empty($query) || $searchType == 'all'): ?>
            <?php if ($result->num_rows > 0): ?>
                <div class="results-count">
                    <p><i class="fas fa-chart-bar"></i> <?php echo $result->num_rows; ?> livre(s) trouvé(s)</p>
                </div>

                <div class="books-grid">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="book-card">
                            <div class="book-cover">
                                <!-- check if the image is available -->
                                <?php if (!empty($row['image']) && file_exists($row['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Couverture de <?php echo htmlspecialchars($row['titre']); ?>">
                                <?php else: ?>
                                    <i class="fas fa-book"></i>
                                <?php endif; ?>
                                <?php
                                $availability = '';
                                if ($row['nombre_exemplaire'] == 0) {
                                    $availability = 'out-of-stock';
                                } elseif ($row['nombre_exemplaire'] < 3) {
                                    $availability = 'low-stock';
                                } else {
                                    $availability = 'available';
                                }
                                ?>
                                <span class="availability-badge <?php echo $availability; ?>">
                                    <?php
                                    echo $row['nombre_exemplaire'] == 0 ? 'Épuisé' : ($row['nombre_exemplaire'] < 3 ? 'Bientôt épuisé' : 'Disponible');
                                    ?>
                                </span>
                            </div>
                            <div class="book-info">
                                <h3 class="book-title"><?php echo htmlspecialchars($row['titre']); ?></h3>
                                <p class="book-author"><?php echo htmlspecialchars($row['auteur']); ?></p>
                                <div class="book-meta">
                                    <span><?php echo htmlspecialchars($row['maison_edition']); ?></span>
                                    <span><?php echo $row['nombre_exemplaire']; ?> exemplaire(s)</span>
                                </div>
                                <div class="book-actions">
                                    <a href="details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Détails
                                    </a>
                                    <?php if (estConnecte()): ?>
                                        <a href="php/wishlist.php?action=add&book_id=<?php echo $row['id']; ?>"
                                            class="btn btn-secondary add-to-wishlist"
                                            onclick="return confirm('Ajouter ce livre à votre liste de lecture ?');">
                                            <i class="fas fa-bookmark"></i> Ajouter
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary"
                                            onclick="alert('Veuillez vous connecter pour ajouter des livres à votre liste.');">
                                            <i class="fas fa-bookmark"></i> Ajouter
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>Aucun résultat trouvé</h3>
                    <p>Aucun livre ne correspond à votre recherche "<?php echo htmlspecialchars($query); ?>".</p>
                    <div class="suggestions">
                        <h4>Suggestions :</h4>
                        <ul>
                            <li>Vérifiez l'orthographe de votre recherche</li>
                            <li>Utilisez des termes plus généraux</li>
                            <li>Essayez une autre catégorie de recherche</li>
                            <li>Consultez notre catalogue complet</li>
                        </ul>
                    </div>
                    <div class="back-to-search">
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-home"></i> Retour à l'accueil
                        </a>
                        <a href="results.php" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Nouvelle recherche
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h3>Recherche vide</h3>
                <p>Veuillez entrer un terme de recherche dans le champ ci-dessus.</p>
                <div class="back-to-search">
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-home"></i> Retour à l'accueil
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'php/footer.php'; ?>




<script src="js/script.js"></script>
<script src="js/search.js"></script>

<?php
// Fermer les connexions
if (isset($stmt)) $stmt->close();
$conn->close();
?>
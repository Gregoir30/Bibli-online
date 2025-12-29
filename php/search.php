<?php
require_once 'php/config.php';

// Récupérer les paramètres de recherche
$query = isset($_GET['query']) ? cleanInput($_GET['query']) : '';
$searchType = isset($_GET['searchType']) ? cleanInput($_GET['searchType']) : 'all';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 12; // Nombre de résultats par page

// Connexion à la base de données
$conn = connectDB();

// Calculer l'offset pour la pagination
$offset = ($page - 1) * $perPage;

// Construire la requête de recherche avec pagination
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
            $whereClause = "WHERE titre LIKE ? OR auteur LIKE ? OR maison_edition LIKE ?";
            $params = ["%$query%", "%$query%", "%$query%"];
            $types = 'sss';
            break;
    }
}

// Compter le nombre total de résultats
$countSql = "SELECT COUNT(*) as total FROM livres $whereClause";
$countStmt = $conn->prepare($countSql);

if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}

$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $perPage);

// Récupérer les résultats paginés
$sql = "SELECT * FROM livres $whereClause ORDER BY titre LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $params[] = $perPage;
    $params[] = $offset;
    $types .= 'ii';
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param("ii", $perPage, $offset);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche - Bibliothèque D-CLIC</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-book-open"></i>
                    <span>Bibliothèque D-CLIC</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                    <li><a href="search.php" class="active"><i class="fas fa-search"></i> Recherche</a></li>
                    <li><a href="wishlist.php"><i class="fas fa-bookmark"></i> Ma liste</a></li>
                    <li><a href="admin.php"><i class="fas fa-cog"></i> Admin</a></li>
                </ul>
                <div class="user-menu">
                    <span>Bienvenue, <strong><?php echo getNomUtilisateur(); ?></strong></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Barre de recherche -->
    <section class="search-section">
        <div class="container">
            <div class="search-box">
                <h2><i class="fas fa-search"></i> Recherche avancée</h2>
                <form action="search.php" method="GET" class="advanced-search-form">
                    <div class="form-group">
                        <div class="search-input-group">
                            <input type="text" name="query" id="searchQuery" 
                                   value="<?php echo htmlspecialchars($query); ?>" 
                                   placeholder="Que cherchez-vous ?" 
                                   autocomplete="off">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Rechercher
                            </button>
                        </div>
                    </div>
                    
                    <div class="search-filters">
                        <div class="filter-group">
                            <h4><i class="fas fa-filter"></i> Filtres de recherche</h4>
                            
                            <div class="filter-options">
                                <label class="filter-option">
                                    <input type="radio" name="searchType" value="all" 
                                           <?php echo ($searchType == 'all') ? 'checked' : ''; ?>>
                                    <span>Tous les critères</span>
                                </label>
                                
                                <label class="filter-option">
                                    <input type="radio" name="searchType" value="titre" 
                                           <?php echo ($searchType == 'titre') ? 'checked' : ''; ?>>
                                    <span><i class="fas fa-book"></i> Titre</span>
                                </label>
                                
                                <label class="filter-option">
                                    <input type="radio" name="searchType" value="auteur" 
                                           <?php echo ($searchType == 'auteur') ? 'checked' : ''; ?>>
                                    <span><i class="fas fa-user"></i> Auteur</span>
                                </label>
                                
                                <label class="filter-option">
                                    <input type="radio" name="searchType" value="edition" 
                                           <?php echo ($searchType == 'edition') ? 'checked' : ''; ?>>
                                    <span><i class="fas fa-building"></i> Maison d'édition</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
                
                <!-- Suggestions de recherche -->
                <div class="search-suggestions">
                    <h4><i class="fas fa-lightbulb"></i> Suggestions :</h4>
                    <div class="suggestion-tags">
                        <a href="search.php?query=roman&searchType=all" class="tag">Roman</a>
                        <a href="search.php?query=poésie&searchType=all" class="tag">Poésie</a>
                        <a href="search.php?query=histoire&searchType=all" class="tag">Histoire</a>
                        <a href="search.php?query=science-fiction&searchType=all" class="tag">Science-fiction</a>
                        <a href="search.php?query=Gallimard&searchType=edition" class="tag">Gallimard</a>
                        <a href="search.php?query=Victor+Hugo&searchType=auteur" class="tag">Victor Hugo</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Résultats -->
    <main class="search-results-container">
        <div class="container">
            <!-- En-tête des résultats -->
            <div class="results-header">
                <?php if (!empty($query)): ?>
                    <h3>
                        <i class="fas fa-search"></i> 
                        Résultats pour "<strong><?php echo htmlspecialchars($query); ?></strong>"
                    </h3>
                <?php else: ?>
                    <h3><i class="fas fa-book"></i> Tous les livres</h3>
                <?php endif; ?>
                
                <div class="results-stats">
                    <span class="total-results">
                        <i class="fas fa-chart-bar"></i> 
                        <?php echo $totalRows; ?> livre(s) trouvé(s)
                    </span>
                    
                    <?php if (!empty($query)): ?>
                        <span class="search-type">
                            <i class="fas fa-filter"></i> 
                            Recherche par : 
                            <?php 
                            switch($searchType) {
                                case 'titre': echo 'Titre'; break;
                                case 'auteur': echo 'Auteur'; break;
                                case 'edition': echo 'Maison d\'édition'; break;
                                default: echo 'Tous les critères'; break;
                            }
                            ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Liste des résultats -->
            <?php if ($result->num_rows > 0): ?>
                <div class="books-grid">
                    <?php while($book = $result->fetch_assoc()): ?>
                        <div class="book-card">
                            <div class="book-cover">
                                <i class="fas fa-book"></i>
                                <?php if ($book['nombre_exemplaire'] == 0): ?>
                                    <span class="availability-badge unavailable">Épuisé</span>
                                <?php elseif ($book['nombre_exemplaire'] < 3): ?>
                                    <span class="availability-badge low">Bientôt épuisé</span>
                                <?php else: ?>
                                    <span class="availability-badge available">Disponible</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="book-info">
                                <h3 class="book-title">
                                    <?php 
                                    // Mettre en évidence la recherche dans le titre
                                    if (!empty($query)) {
                                        echo highlightSearchTerm(htmlspecialchars($book['titre']), $query);
                                    } else {
                                        echo htmlspecialchars($book['titre']);
                                    }
                                    ?>
                                </h3>
                                
                                <p class="book-author">
                                    <i class="fas fa-user"></i>
                                    <?php 
                                    if (!empty($query)) {
                                        echo highlightSearchTerm(htmlspecialchars($book['auteur']), $query);
                                    } else {
                                        echo htmlspecialchars($book['auteur']);
                                    }
                                    ?>
                                </p>
                                
                                <div class="book-description-preview">
                                    <?php 
                                    $description = htmlspecialchars($book['description']);
                                    if (strlen($description) > 100) {
                                        echo substr($description, 0, 100) . '...';
                                    } else {
                                        echo $description;
                                    }
                                    ?>
                                </div>
                                
                                <div class="book-meta">
                                    <span class="meta-item">
                                        <i class="fas fa-building"></i>
                                        <?php 
                                        if (!empty($query)) {
                                            echo highlightSearchTerm(htmlspecialchars($book['maison_edition']), $query);
                                        } else {
                                            echo htmlspecialchars($book['maison_edition']);
                                        }
                                        ?>
                                    </span>
                                    
                                    <span class="meta-item">
                                        <i class="fas fa-copy"></i>
                                        <?php echo $book['nombre_exemplaire']; ?> exemplaire(s)
                                    </span>
                                </div>
                                
                                <div class="book-actions">
                                    <a href="details.php?id=<?php echo $book['id']; ?>" 
                                       class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Détails
                                    </a>
                                    
                                    <?php if (estConnecte()): ?>
                                        <a href="php/wishlist.php?action=add&book_id=<?php echo $book['id']; ?>" 
                                           class="btn btn-secondary add-to-wishlist"
                                           data-book-id="<?php echo $book['id']; ?>"
                                           data-book-title="<?php echo htmlspecialchars($book['titre']); ?>">
                                            <i class="fas fa-bookmark"></i> Ajouter
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary" 
                                                onclick="showLoginAlert()">
                                            <i class="fas fa-bookmark"></i> Ajouter
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <ul class="pagination-list">
                            <?php if ($page > 1): ?>
                                <li>
                                    <a href="search.php?query=<?php echo urlencode($query); ?>&searchType=<?php echo $searchType; ?>&page=<?php echo $page - 1; ?>" 
                                       class="pagination-link">
                                        <i class="fas fa-chevron-left"></i> Précédent
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php 
                            // Afficher les numéros de page
                            $startPage = max(1, $page - 2);
                            $endPage = min($totalPages, $page + 2);
                            
                            for ($i = $startPage; $i <= $endPage; $i++): ?>
                                <li>
                                    <a href="search.php?query=<?php echo urlencode($query); ?>&searchType=<?php echo $searchType; ?>&page=<?php echo $i; ?>" 
                                       class="pagination-link <?php echo ($i == $page) ? 'active' : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $totalPages): ?>
                                <li>
                                    <a href="search.php?query=<?php echo urlencode($query); ?>&searchType=<?php echo $searchType; ?>&page=<?php echo $page + 1; ?>" 
                                       class="pagination-link">
                                        Suivant <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <!-- Aucun résultat -->
                <div class="no-results">
                    <div class="no-results-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h4>Aucun livre trouvé</h4>
                    
                    <?php if (!empty($query)): ?>
                        <p>Votre recherche pour "<strong><?php echo htmlspecialchars($query); ?></strong>" n'a donné aucun résultat.</p>
                        <div class="suggestions">
                            <h5>Suggestions :</h5>
                            <ul>
                                <li>Vérifiez l'orthographe des mots</li>
                                <li>Utilisez des termes plus généraux</li>
                                <li>Essayez d'autres critères de recherche</li>
                                <li>Consultez notre catalogue complet</li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <p>Aucun livre n'est disponible dans la bibliothèque pour le moment.</p>
                    <?php endif; ?>
                    
                    <div class="action-buttons">
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-home"></i> Retour à l'accueil
                        </a>
                        <a href="search.php" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Nouvelle recherche
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Bibliothèque D-CLIC</h3>
                    <p>Projet réalisé dans le cadre du programme D-CLIC de l'Organisation Internationale de la Francophonie.</p>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p><i class="fas fa-envelope"></i> dclicoiftogo@gmail.com</p>
                    <p><i class="fas fa-phone"></i> (+228) 719 987 05</p>
                </div>
                <div class="footer-section">
                    <h3>Formations OIF</h3>
                    <ul>
                        <li>Développement Web</li>
                        <li>Développement Mobile</li>
                        <li>Marketing Numérique</li>
                        <li>Cybersécurité</li>
                        <li>Intelligence Artificielle</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Bibliothèque en Ligne - Programme D-CLIC OIF. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts JavaScript -->
    <script>
        // Fonction pour mettre en évidence les termes de recherche
        function highlightSearchTerm(text, query) {
            if (!query) return text;
            
            const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
            return text.replace(regex, '<mark class="highlight">$1</mark>');
        }
        
        // Fonction pour ajouter à la liste de lecture avec confirmation
        document.addEventListener('DOMContentLoaded', function() {
            const addButtons = document.querySelectorAll('.add-to-wishlist');
            
            addButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const bookId = this.dataset.bookId;
                    const bookTitle = this.dataset.bookTitle;
                    
                    if (confirm(`Ajouter "${bookTitle}" à votre liste de lecture ?`)) {
                        window.location.href = this.href;
                    }
                });
            });
            
            // Recherche en temps réel
            const searchInput = document.getElementById('searchQuery');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    // Vous pouvez implémenter une recherche en temps réel ici
                    // en utilisant AJAX
                });
            }
        });
        
        function showLoginAlert() {
            alert('Vous devez être connecté pour ajouter des livres à votre liste de lecture.');
        }
    </script>
    
    <style>
        /* Styles spécifiques à la page de recherche */
        .search-section {
            background: linear-gradient(135deg, #2c3e50 0%, #1a2530 100%);
            padding: 40px 0;
            color: white;
        }
        
        .search-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .search-box h2 {
            color: white;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .search-input-group {
            display: flex;
            gap: 10px;
        }
        
        .search-input-group input {
            flex: 1;
            padding: 15px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .search-filters {
            margin-top: 25px;
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }
        
        .filter-group h4 {
            color: white;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-options {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .filter-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            transition: background 0.3s;
        }
        
        .filter-option:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .filter-option input[type="radio"] {
            margin: 0;
        }
        
        .filter-option span {
            color: white;
        }
        
        .search-suggestions {
            margin-top: 25px;
        }
        
        .search-suggestions h4 {
            color: white;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .suggestion-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .suggestion-tags .tag {
            padding: 8px 15px;
            background: rgba(52, 152, 219, 0.3);
            color: white;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s;
            border: 1px solid rgba(52, 152, 219, 0.5);
        }
        
        .suggestion-tags .tag:hover {
            background: rgba(52, 152, 219, 0.5);
        }
        
        /* Résultats */
        .search-results-container {
            padding: 40px 0;
            background-color: #f5f7fa;
        }
        
        .results-header {
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .results-header h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .results-stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .results-stats span {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Badges de disponibilité */
        .availability-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .availability-badge.available {
            background-color: #2ecc71;
            color: white;
        }
        
        .availability-badge.low {
            background-color: #f39c12;
            color: white;
        }
        
        .availability-badge.unavailable {
            background-color: #e74c3c;
            color: white;
        }
        
        /* Description des livres */
        .book-description-preview {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin: 10px 0;
            line-height: 1.5;
        }
        
        .book-meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 15px 0;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7f8c8d;
            font-size: 0.85rem;
        }
        
        /* Mise en évidence des termes de recherche */
        .highlight {
            background-color: #ffeaa7;
            padding: 2px 4px;
            border-radius: 3px;
        }
        
        /* Pagination */
        .pagination {
            margin-top: 40px;
            display: flex;
            justify-content: center;
        }
        
        .pagination-list {
            display: flex;
            list-style: none;
            gap: 5px;
        }
        
        .pagination-link {
            padding: 10px 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            text-decoration: none;
            color: #2c3e50;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .pagination-link:hover {
            background: #f8f9fa;
            border-color: #3498db;
        }
        
        .pagination-link.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        /* Aucun résultat */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .no-results-icon {
            font-size: 4rem;
            color: #bdc3c7;
            margin-bottom: 20px;
        }
        
        .no-results h4 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .no-results p {
            color: #7f8c8d;
            max-width: 600px;
            margin: 0 auto 20px;
            line-height: 1.6;
        }
        
        .suggestions {
            margin: 30px auto;
            max-width: 600px;
            text-align: left;
        }
        
        .suggestions h5 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .suggestions ul {
            list-style: none;
            padding: 0;
        }
        
        .suggestions li {
            padding: 8px 0;
            color: #7f8c8d;
            position: relative;
            padding-left: 25px;
        }
        
        .suggestions li:before {
            content: "•";
            color: #3498db;
            position: absolute;
            left: 0;
            font-size: 1.2rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .search-input-group {
                flex-direction: column;
            }
            
            .filter-options {
                flex-direction: column;
            }
            
            .results-stats {
                flex-direction: column;
                gap: 10px;
            }
            
            .pagination-list {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</body>
</html>

<?php
// Fonction pour mettre en évidence les termes de recherche
function highlightSearchTerm($text, $query) {
    if (empty($query)) return $text;
    
    // Échapper les caractères spéciaux pour la regex
    $escapedQuery = preg_quote($query, '/');
    
    // Mettre en évidence le terme (insensible à la casse)
    $highlighted = preg_replace(
        "/($escapedQuery)/i", 
        '<mark class="highlight">$1</mark>', 
        $text
    );
    
    return $highlighted;
}

// Fermer les connexions
if (isset($stmt)) $stmt->close();
if (isset($countStmt)) $countStmt->close();
$conn->close();
?>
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
    // Rediriger si le livre n'existe pas
    header('Location: index.php?error=book_not_found');
    exit();
}

$book = $result->fetch_assoc();
$stmt->close();

// Récupérer les informations de l'utilisateur connecté
$user_id = null;
$user_name = "Invité";
if (estConnecte()) {
    $user_id = $_SESSION['user_id'];
    $user_name = getNomUtilisateur();
}

// Vérifier si le livre est déjà dans la liste de lecture
$in_wishlist = false;
$wishlist_id = null;
$date_retour = null; // Variable ajoutée pour la date de retour

if ($user_id) {
    $check_sql = "SELECT id, date_retour FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $book_id, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $in_wishlist = true;
        $wishlist_data = $check_result->fetch_assoc();
        $wishlist_id = $wishlist_data['id'];
        $date_retour = $wishlist_data['date_retour'];
    }
    $check_stmt->close();
}

// Récupérer les livres similaires (même auteur ou même maison d'édition)
$similar_sql = "SELECT * FROM livres 
                WHERE (auteur = ? OR maison_edition = ?) 
                AND id != ? 
                ORDER BY RAND() 
                LIMIT 4";
$similar_stmt = $conn->prepare($similar_sql);
$similar_stmt->bind_param("ssi", $book['auteur'], $book['maison_edition'], $book_id);
$similar_stmt->execute();
$similar_result = $similar_stmt->get_result();

// Récupérer les statistiques d'emprunt
$stats_sql = "SELECT 
                COUNT(*) as total_borrows, 
                COUNT(DISTINCT id_lecteur) as unique_readers,
                MIN(date_emprunt) as first_borrow,
                MAX(date_emprunt) as last_borrow
              FROM liste_lecture 
              WHERE id_livre = ?";
$stats_stmt = $conn->prepare($stats_sql);
$stats_stmt->bind_param("i", $book_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$borrow_stats = $stats_result->fetch_assoc();

// Si aucune statistique, initialiser avec des valeurs par défaut
if (!$borrow_stats) {
    $borrow_stats = [
        'total_borrows' => 0,
        'unique_readers' => 0,
        'first_borrow' => null,
        'last_borrow' => null
    ];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['titre']); ?> - Bibliothèque D-CLIC</title>
    <meta name="description" content="<?php echo htmlspecialchars(substr($book['description'], 0, 160)); ?>">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/details.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="js/script.js" defer></script>
    <style>
        /* Styles CSS intégrés - voir à la fin du fichier */
    </style>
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
                    <li><a href="search.php"><i class="fas fa-search"></i> Recherche</a></li>
                    <li><a href="wishlist.php"><i class="fas fa-bookmark"></i> Ma liste</a></li>
                    <?php if (estConnecte() && $_SESSION['user_id'] == 1): ?>
                    <li><a href="admin.php"><i class="fas fa-cog"></i> Admin</a></li>
                    <?php endif; ?>
                </ul>
                <div class="user-menu">
                    <span>Bienvenue, <strong><?php echo htmlspecialchars($user_name); ?></strong></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="book-details-page">
        <div class="container">
            <!-- Fil d'Ariane -->
            <nav class="breadcrumb">
                <ol>
                    <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                    <li><a href="search.php">Recherche</a></li>
                    <li><span><?php echo htmlspecialchars($book['titre']); ?></span></li>
                </ol>
            </nav>
            
            <!-- Détails du livre -->
            <div class="book-detail-container">
                <!-- Section principale -->
                <div class="book-main-section">
                    <!-- Couverture et infos rapides -->
                    <div class="book-cover-section">
                        <div class="book-cover-large">
                            <i class="fas fa-book"></i>
                            <div class="book-badges">
                                <?php if ($book['nombre_exemplaire'] == 0): ?>
                                    <span class="badge badge-danger">Épuisé</span>
                                <?php elseif ($book['nombre_exemplaire'] < 3): ?>
                                    <span class="badge badge-warning">Bientôt épuisé</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Disponible</span>
                                <?php endif; ?>
                                
                                <?php if ($borrow_stats['total_borrows'] > 10): ?>
                                    <span class="badge badge-popular">Populaire</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="quick-info">
                            <div class="info-item">
                                <i class="fas fa-copy"></i>
                                <div>
                                    <span class="label">Exemplaires</span>
                                    <span class="value"><?php echo $book['nombre_exemplaire']; ?></span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-users"></i>
                                <div>
                                    <span class="label">Lecteurs</span>
                                    <span class="value"><?php echo $borrow_stats['unique_readers']; ?></span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-exchange-alt"></i>
                                <div>
                                    <span class="label">Emprunts</span>
                                    <span class="value"><?php echo $borrow_stats['total_borrows']; ?></span>
                                </div>
                            </div>
                            
                            <?php if ($borrow_stats['first_borrow']): ?>
                                <div class="info-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <div>
                                        <span class="label">Premier emprunt</span>
                                        <span class="value"><?php echo date('d/m/Y', strtotime($borrow_stats['first_borrow'])); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Informations détaillées -->
                    <div class="book-info-section">
                        <h1 class="book-title"><?php echo htmlspecialchars($book['titre']); ?></h1>
                        
                        <div class="book-author">
                            <i class="fas fa-user-pen"></i>
                            <span><?php echo htmlspecialchars($book['auteur']); ?></span>
                        </div>
                        
                        <div class="book-publisher">
                            <i class="fas fa-building"></i>
                            <span><?php echo htmlspecialchars($book['maison_edition']); ?></span>
                        </div>
                        
                        <div class="book-meta">
                            <span class="meta-item">
                                <i class="fas fa-calendar-plus"></i>
                                Ajouté le : <?php echo date('d/m/Y', strtotime($book['date_ajout'])); ?>
                            </span>
                            <span class="meta-item">
                                <i class="fas fa-id-badge"></i>
                                Référence : #<?php echo str_pad($book['id'], 6, '0', STR_PAD_LEFT); ?>
                            </span>
                        </div>
                        <div class="availability-info">
                            date de retour : <?php echo date('d/m/Y', strtotime($date_retour)); ?>
                        </div>
                        <?php if ($in_wishlist && $date_retour): ?>
                            <div class="availability-info">
                                <i class="fas fa-calendar-check"></i>
                                <span>
                                    Date de retour prévue :
                                    <strong><?php echo date('d/m/Y', strtotime($date_retour)); ?></strong>
                                </span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="book-description">
                            <h3><i class="fas fa-align-left"></i> Description</h3>
                            <div class="description-content">
                                <?php 
                                $description = htmlspecialchars($book['description']);
                                echo nl2br($description);
                                ?>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="book-actions-section">
                            <div class="action-buttons">
                                <a href="search.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour à la recherche
                                </a>
                                
                                <?php if ($book['nombre_exemplaire'] > 0): ?>
                                    <?php if ($user_id): ?>
                                        <?php if ($in_wishlist): ?>
                                            <button class="btn btn-success" id="alreadyInListBtn">
                                                <i class="fas fa-check"></i> Déjà dans votre liste
                                            </button>
                                            
                                            <a href="#" class="btn btn-danger" 
                                            onclick="return removeFromWishlist(<?php echo $wishlist_id; ?>, '<?php echo addslashes($book['titre']); ?>')">
                                                <i class="fas fa-times"></i> Retirer
                                            </a>
                                        <?php else: ?>
                                            <a href="#" class="btn btn-primary" 
                                            onclick="return addToWishlist(<?php echo $book['id']; ?>, '<?php echo addslashes($book['titre']); ?>')">
                                                <i class="fas fa-bookmark"></i> Ajouter à ma liste
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <button class="btn btn-primary" onclick="showLoginPrompt()">
                                            <i class="fas fa-bookmark"></i> Ajouter à ma liste
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button class="btn btn-outline" onclick="shareBook()">
                                        <i class="fas fa-share-alt"></i> Partager
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-disabled" disabled>
                                        <i class="fas fa-ban"></i> Indisponible
                                    </button>
                                    <a href="search.php?query=<?php echo urlencode($book['auteur']); ?>&searchType=auteur" 
                                    class="btn btn-secondary">
                                        <i class="fas fa-search"></i> Voir d'autres livres de cet auteur
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Statistiques et informations supplémentaires -->
                <div class="book-secondary-section">
                    <!-- Statistiques d'emprunt -->
                    <div class="stats-card">
                        <h3><i class="fas fa-chart-bar"></i> Statistiques</h3>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-value"><?php echo $borrow_stats['total_borrows']; ?></div>
                                <div class="stat-label">Emprunts totaux</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value"><?php echo $borrow_stats['unique_readers']; ?></div>
                                <div class="stat-label">Lecteurs uniques</div>
                            </div>
                            <?php if ($borrow_stats['first_borrow']): ?>
                                <div class="stat-item">
                                    <div class="stat-value"><?php echo date('M Y', strtotime($borrow_stats['first_borrow'])); ?></div>
                                    <div class="stat-label">Premier emprunt</div>
                                </div>
                            <?php endif; ?>
                            <?php if ($borrow_stats['last_borrow']): ?>
                                <div class="stat-item">
                                    <div class="stat-value"><?php echo date('M Y', strtotime($borrow_stats['last_borrow'])); ?></div>
                                    <div class="stat-label">Dernier emprunt</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Informations techniques -->
                    <div class="info-card">
                        <h3><i class="fas fa-info-circle"></i> Informations techniques</h3>
                        <div class="info-list">
                            <div class="info-row">
                                <span class="info-label">Référence</span>
                                <span class="info-value">#<?php echo str_pad($book['id'], 6, '0', STR_PAD_LEFT); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Date d'ajout</span>
                                <span class="info-value"><?php echo date('d/m/Y', strtotime($book['date_ajout'])); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Statut</span>
                                <span class="info-value">
                                    <?php if ($book['nombre_exemplaire'] == 0): ?>
                                        <span class="status unavailable">Indisponible</span>
                                    <?php elseif ($book['nombre_exemplaire'] < 3): ?>
                                        <span class="status low">Stock faible</span>
                                    <?php else: ?>
                                        <span class="status available">Disponible</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <?php if ($in_wishlist): ?>
                                <div class="info-row">
                                    <span class="info-label">Votre statut</span>
                                    <span class="info-value">
                                        <span class="status in-list">Dans votre liste</span>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Partage -->
                    <div class="share-card">
                        <h3><i class="fas fa-share-alt"></i> Partager</h3>
                        <div class="share-buttons">
                            <button class="share-btn facebook" onclick="shareOnFacebook()">
                                <i class="fab fa-facebook-f"></i>
                            </button>
                            <button class="share-btn twitter" onclick="shareOnTwitter()">
                                <i class="fab fa-twitter"></i>
                            </button>
                            <button class="share-btn whatsapp" onclick="shareOnWhatsApp()">
                                <i class="fab fa-whatsapp"></i>
                            </button>
                            <button class="share-btn email" onclick="shareByEmail()">
                                <i class="fas fa-envelope"></i>
                            </button>
                            <button class="share-btn copy" onclick="copyLink()">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Livres similaires -->
            <?php if ($similar_result->num_rows > 0): ?>
                <section class="similar-books-section">
                    <h2><i class="fas fa-book-open"></i> Livres similaires</h2>
                    <div class="similar-books-grid">
                        <?php while($similar = $similar_result->fetch_assoc()): ?>
                            <div class="similar-book-card">
                                <div class="similar-book-cover">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="similar-book-info">
                                    <h4><?php echo htmlspecialchars($similar['titre']); ?></h4>
                                    <p class="similar-book-author"><?php echo htmlspecialchars($similar['auteur']); ?></p>
                                    <div class="similar-book-meta">
                                        <span><?php echo htmlspecialchars($similar['maison_edition']); ?></span>
                                        <span><?php echo $similar['nombre_exemplaire']; ?> exemplaire(s)</span>
                                    </div>
                                    <a href="details.php?id=<?php echo $similar['id']; ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </section>
            <?php endif; ?>
            
            <!-- Actions administratives (si admin) -->
            <?php if (estConnecte() && $_SESSION['user_id'] == 1): ?>
                <div class="admin-actions-section">
                    <h3><i class="fas fa-cog"></i> Actions administratives</h3>
                    <div class="admin-buttons">
                        <a href="admin.php?edit=<?php echo $book['id']; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier ce livre
                        </a>
                        <button class="btn btn-danger" onclick="return confirmDelete()">
                            <i class="fas fa-trash"></i> Supprimer ce livre
                        </button>
                        <a href="stats.php?book_id=<?php echo $book['id']; ?>" class="btn btn-info">
                            <i class="fas fa-chart-line"></i> Statistiques détaillées
                        </a>
                    </div>
                </div>
                
                <div id="deleteConfirmation" style="display: none; margin-top: 20px; padding: 20px; background: #f8d7da; border-radius: 8px;">
                    <h4><i class="fas fa-exclamation-triangle"></i> Confirmer la suppression</h4>
                    <p>Êtes-vous sûr de vouloir supprimer "<?php echo htmlspecialchars($book['titre']); ?>" ?</p>
                    <p><strong>Attention :</strong> Cette action est irréversible et supprimera également tous les emprunts associés.</p>
                    <div style="margin-top: 15px;">
                        <form method="POST" action="php/crud.php" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Confirmer la suppression
                            </button>
                        </form>
                        <button onclick="cancelDelete()" class="btn btn-secondary" style="margin-left: 10px;">
                            <i class="fas fa-times"></i> Annuler
                        </button>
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
    <script src="js/script.js"></script>
    <script src="js/details.js"></script>

    

</body>
</html>

<?php
// Fermer les connexions
if (isset($similar_stmt)) $similar_stmt->close();
if (isset($stats_stmt)) $stats_stmt->close();
if (isset($conn)) $conn->close();
?>
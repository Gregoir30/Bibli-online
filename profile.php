<?php
require_once 'php/config.php';

// Vérifier si l'utilisateur est connecté
if (!estConnecte()) {
    // Sauvegarder l'URL de la page actuelle pour rediriger après la connexion
    $_SESSION['redirect_url'] = 'profile.php';
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = connectDB();

$message = '';
$error = '';

// Traitement du changement de mot de passe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Le nouveau mot de passe et la confirmation ne correspondent pas.";
    } else {
        // Récupérer le mot de passe actuel de l'utilisateur
        $stmt = $conn->prepare("SELECT mot_de_passe FROM lecteurs WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_data = $result->fetch_assoc();
        $stmt->close();

        if ($user_data && password_verify($current_password, $user_data['mot_de_passe'])) {
            // Le mot de passe actuel est correct, on peut le changer
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE lecteurs SET mot_de_passe = ? WHERE id = ?");
            $update_stmt->bind_param("si", $hashed_password, $user_id);
            if ($update_stmt->execute()) {
                $message = "Votre mot de passe a été mis à jour avec succès.";
            } else {
                $error = "Une erreur est survenue lors de la mise à jour de votre mot de passe.";
            }
            $update_stmt->close();
        } else {
            $error = "Votre mot de passe actuel est incorrect.";
        }
    }
}

// Récupérer les informations de l'utilisateur
$stmt = $conn->prepare("SELECT nom, prenom, email FROM lecteurs WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Récupérer la wishlist de l'utilisateur
$wishlist_stmt = $conn->prepare("SELECT l.* FROM livres l JOIN liste_lecture w ON l.id = w.id_livre WHERE w.id_lecteur = ?");
$wishlist_stmt->bind_param("i", $user_id);
$wishlist_stmt->execute();
$wishlist_result = $wishlist_stmt->get_result();

require_once 'php/header.php';
?>

<link rel="stylesheet" href="css/profile_styles.css">

<main class="container profile-page">
    <div class="profile-header">
        <h1>Mon Profil</h1>
        <p>Gérez vos informations personnelles et consultez votre activité.</p>
    </div>

    <div class="profile-content">
        <div class="profile-sidebar">
            <div class="user-card">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h3><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></h3>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <ul class="profile-nav">
                <li class="active"><a href="#info" data-section="info-section"><i class="fas fa-user-circle"></i> Informations</a></li>
                <li><a href="#wishlist" data-section="wishlist-section"><i class="fas fa-heart"></i> Ma Wishlist</a></li>
                <li><a href="#emprunts" data-section="emprunts-section"><i class="fas fa-book-reader"></i> Mes Emprunts</a></li>
                <li><a href="#password" data-section="password-section"><i class="fas fa-key"></i> Changer de mot de passe</a></li>
            </ul>
        </div>

        <div class="profile-main">
            <div id="info-section" class="profile-section active">
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-user-circle"></i> Informations Personnelles</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Nom:</strong> <?php echo htmlspecialchars($user['nom']); ?></p>
                        <p><strong>Prénom:</strong> <?php echo htmlspecialchars($user['prenom']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                </div>
            </div>

            <div id="wishlist-section" class="profile-section">
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-heart"></i> Ma Wishlist</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($wishlist_result->num_rows > 0): ?>
                            <div class="wishlist-grid">
                                <?php while($livre = $wishlist_result->fetch_assoc()): ?>
                                    <div class="book-card-small">
                                        <a href="details.php?id=<?php echo $livre['id']; ?>">
                                            <img src="<?php echo htmlspecialchars($livre['image']); ?>" alt="Couverture de <?php echo htmlspecialchars($livre['titre']); ?>">
                                            <div class="book-card-small-title"><?php echo htmlspecialchars($livre['titre']); ?></div>
                                        </a>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p>Votre wishlist est vide pour le moment.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div id="emprunts-section" class="profile-section">
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-book-reader"></i> Mes Emprunts</h3>
                    </div>
                    <div class="card-body">
                        <p>Cette fonctionnalité est en cours de développement.</p>
                    </div>
                </div>
            </div>

            <div id="password-section" class="profile-section">
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-key"></i> Changer de mot de passe</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-success"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST" action="profile.php">
                            <input type="hidden" name="change_password" value="1">
                            <div class="form-group">
                                <label for="current_password">Mot de passe actuel</label>
                                <input type="password" id="current_password" name="current_password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="new_password">Nouveau mot de passe</label>
                                <input type="password" id="new_password" name="new_password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirmer le nouveau mot de passe</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.profile-nav a');
    const sections = document.querySelectorAll('.profile-section');

    // Function to handle section switching
    function switchSection(hash) {
        let targetSectionId = hash ? hash.substring(1) + '-section' : 'info-section';
        
        // Default to 'info-section' if target is not found
        if (!document.getElementById(targetSectionId)) {
            targetSectionId = 'info-section';
        }

        sections.forEach(section => {
            if (section.id === targetSectionId) {
                section.classList.add('active');
            } else {
                section.classList.remove('active');
            }
        });

        navLinks.forEach(link => {
            if (link.getAttribute('href') === '#' + targetSectionId.replace('-section', '')) {
                link.parentElement.classList.add('active');
            } else {
                link.parentElement.classList.remove('active');
            }
        });
    }

    // Initial section based on URL hash
    switchSection(window.location.hash);

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetHash = this.getAttribute('href');
            history.pushState(null, null, targetHash); // Update URL without reloading
            switchSection(targetHash);
        });
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
        switchSection(window.location.hash);
    });
});
</script>

<?php
$wishlist_stmt->close();
$conn->close();
require_once 'php/footer.php';
?>
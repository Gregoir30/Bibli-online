<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/footer.css">
        <link rel="stylesheet" href="css/results.css">

</head>
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header>
    <div class="container">
        <a href="/index.php" class="logo">Biblio-Online</a>
        
        <nav class="main-nav">
            <ul>
                <li><a href="/index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Accueil</a></li>
                <li><a href="/results.php" class="<?php echo ($current_page == 'results.php') ? 'active' : ''; ?>">Catalogue</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="/wishlist.php" class="<?php echo ($current_page == 'wishlist.php') ? 'active' : ''; ?>">Ma Liste</a></li>
                    <li><a href="/profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">Mon Profil</a></li>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li><a href="/admin.php" class="<?php echo ($current_page == 'admin.php') ? 'active' : ''; ?>">Admin</a></li>
                        <li><a href="stat.php" class="<?php echo ($current_page == 'stat.php') ? 'active' : ''; ?>">Statistique</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="header-right">
            <!-- <form action="/results.php" method="get" class="search-form">
                <input type="text" name="query" placeholder="Rechercher un livre..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form> -->

            <div class="user-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="user-info">Bonjour, <?php echo htmlspecialchars($_SESSION['user_prenom']); ?></span>
                    <a href="/php/auth.php?action=logout" class="btn-logout">Déconnexion</a>
                <?php else: ?>
                    <a href="/login.php" class="btn-login">Connexion</a>
                    <a href="/register.php" class="btn-register">Inscription</a>
                <?php endif; ?>
            </div>

            <button class="hamburger-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>
<div class="mobile-nav">
    <ul>
        <li><a href="/index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Accueil</a></li>
        <li><a href="/results.php" class="<?php echo ($current_page == 'results.php') ? 'active' : ''; ?>">Catalogue</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="/wishlist.php" class="<?php echo ($current_page == 'wishlist.php') ? 'active' : ''; ?>">Ma Liste</a></li>
            <li><a href="/profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">Mon Profil</a></li>
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <li><a href="/admin.php" class="<?php echo ($current_page == 'admin.php') ? 'active' : ''; ?>">Admin</a></li>
            <?php endif; ?>
            <li><a href="/php/auth.php?action=logout">Déconnexion</a></li>
        <?php else: ?>
            <li><a href="/login.php">Connexion</a></li>
            <li><a href="/register.php">Inscription</a></li>
        <?php endif; ?>
    </ul>
</div>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Bibliothèque D-CLIC</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="../css/admin_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-book-open"></i>
                    <span>Bibliothèque D-CLIC</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="../index.php"><i class="fas fa-home"></i> Accueil</a></li>
                    <li><a href="../results.php"><i class="fas fa-search"></i> Recherche</a></li>
                    <li><a href="../wishlist.php"><i class="fas fa-bookmark"></i> Ma liste</a></li>
                    <li><a href="admin.php" class="active"><i class="fas fa-cog"></i> Admin</a></li>
                </ul>
                <div class="user-menu">
                    <span>Administrateur, <strong><?php echo getNomUtilisateur(); ?></strong></span>
                </div>
            </nav>
        </div>
    </header>
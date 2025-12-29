<?php
require_once('php/config.php');
require_once('php/stat_logic.php');
$db = connectDB();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Bibliothèque</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/stat_styles.css">
</head>
<body>
    <?php include 'php/header.php'; ?>

    <main>
        <div class="container">
           
            <?php
            // Inclure la vue pour afficher les statistiques
            require_once('php/stat_view.php');
            ?>
        </div>
    </main>

    <?php include 'php/footer.php'; ?>
</body>
</html>
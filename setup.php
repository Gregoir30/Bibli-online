<?php
$baseDir = __DIR__;

// Liste des dossiers à créer
$folders = [
    'css',
    'js',
    'php',
    'assets/images'
];

// Liste des fichiers à créer
$files = [
    'index.php',
    'results.php',
    'details.php',
    'wishlist.php',
    'admin.php',
    'css/style.css',
    'css/responsive.css',
    'js/script.js',
    'js/search.js',
    'php/config.php',
    'php/search.php',
    'php/details.php',
    'php/wishlist.php',
    'php/crud.php',
    'php/database.sql'
];

// Créer les dossiers
foreach ($folders as $folder) {
    $folderPath = $baseDir . DIRECTORY_SEPARATOR . $folder;
    if (!is_dir($folderPath)) {
        mkdir($folderPath, 0777, true);
        echo "Dossier créé : $folderPath\n";
    } else {
        echo "Dossier existe déjà : $folderPath\n";
    }
}

// Créer les fichiers
foreach ($files as $file) {
    $filePath = $baseDir . DIRECTORY_SEPARATOR . $file;
    if (!file_exists($filePath)) {
        file_put_contents($filePath, ""); // Crée un fichier vide
        echo "Fichier créé : $filePath\n";
    } else {
        echo "Fichier existe déjà : $filePath\n";
    }
}
?>
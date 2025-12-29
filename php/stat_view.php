<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Bibliothèque D-CLIC</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="../css/stat_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <main class="stats-container">
        <div class="container">
            <div class="stats-header">
                <h1><i class="fas fa-chart-bar"></i> Statistiques de la bibliothèque</h1>
                <p>Vue d'ensemble des données et activités</p>
            </div>
            
            <div class="stats-overview">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_livres']; ?></h3>
                        <p>Livres différents</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-copy"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_exemplaires']; ?></h3>
                        <p>Exemplaires totaux</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_lecteurs']; ?></h3>
                        <p>Lecteurs inscrits</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_emprunts']; ?></h3>
                        <p>Emprunts totaux</p>
                    </div>
                </div>
            </div>
            
            <div class="stats-charts">
                <div class="chart-container">
                    <h3><i class="fas fa-chart-pie"></i> Répartition par maison d'édition</h3>
                    <canvas id="editionChart"></canvas>
                </div>
                
                <div class="chart-container">
                    <h3><i class="fas fa-chart-line"></i> Livres les plus populaires</h3>
                    <canvas id="popularityChart"></canvas>
                </div>
            </div>
            
            <div class="stats-tables">
                <div class="table-container">
                    <h3><i class="fas fa-bookmark"></i> Derniers emprunts</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Livre</th>
                                    <th>Lecteur</th>
                                    <th>Date d'emprunt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats['derniers_emprunts'] as $emprunt): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($emprunt['titre']); ?></td>
                                        <td><?php echo htmlspecialchars($emprunt['prenom'] . ' ' . $emprunt['nom']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($emprunt['date_emprunt'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="table-container">
                    <h3><i class="fas fa-building"></i> Maisons d'édition</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Maison d'édition</th>
                                    <th>Nombre de livres</th>
                                    <th>Exemplaires</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats['par_edition'] as $edition): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($edition['maison_edition']); ?></td>
                                        <td><?php echo $edition['count']; ?></td>
                                        <td><?php echo $edition['exemplaires']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>



    <script>
        // Données pour les graphiques
        const editionLabels = <?php echo json_encode(array_column($stats['par_edition'], 'maison_edition')); ?>;
        const editionData = <?php echo json_encode(array_column($stats['par_edition'], 'count')); ?>;
        
        const popularityLabels = <?php echo json_encode(array_column($stats['livres_populaires'], 'titre')); ?>;
        const popularityData = <?php echo json_encode(array_column($stats['livres_populaires'], 'emprunts_count')); ?>;
        
        // Graphique des éditions
        const editionCtx = document.getElementById('editionChart').getContext('2d');
        new Chart(editionCtx, {
            type: 'pie',
            data: {
                labels: editionLabels,
                datasets: [{
                    data: editionData,
                    backgroundColor: [
                        '#3498db', '#2ecc71', '#e74c3c', '#f39c12',
                        '#9b59b6', '#1abc9c', '#34495e', '#d35400'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Graphique de popularité
        const popularityCtx = document.getElementById('popularityChart').getContext('2d');
        new Chart(popularityCtx, {
            type: 'bar',
            data: {
                labels: popularityLabels,
                datasets: [{
                    label: 'Nombre d\'emprunts',
                    data: popularityData,
                    backgroundColor: '#3498db',
                    borderColor: '#2980b9',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
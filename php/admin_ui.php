<main class="admin-container">
    <div class="container">
        <div class="admin-header">
            <h1><i class="fas fa-cog"></i> Administration de la bibliothèque</h1>
            <p>Gérez les livres de la bibliothèque</p>
        </div>
        
        <?php echo $message; ?>
        
        <div class="admin-actions">
            <button class="btn btn-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Ajouter un livre
            </button>
            <a href="admin.php?export=csv" class="btn btn-secondary">
                <i class="fas fa-download"></i> Exporter CSV
            </a>
            <button class="btn btn-info" onclick="location.reload()">
                <i class="fas fa-sync"></i> Actualiser
            </button>
            <button class="btn btn-danger" onclick="window.location.href='stat.php'">
                <i class="fas fa-chart-bar"></i> Statistiques
            </button>

        </div>

        <div class="admin-tabs">
            <button class="tab-link active" onclick="openTab(event, 'books-section')">Livres</button>
            <button class="tab-link" onclick="openTab(event, 'readers-section')">Lecteurs</button>
        </div>
        
        <div id="books-section" class="tab-content active">
            <div class="books-table">
                <?php if ($result && $result->num_rows > 0): ?>
                    <table>
                        <thead style="border-bottom: 1px black solid;
                        border-radius: 5px;">
                            <tr>
                                <th>ID</th>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Éditeur</th>
                                <th>Exemplaires</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['titre']); ?></td>
                                    <td><?php echo htmlspecialchars($row['auteur']); ?></td>
                                    <td><?php echo htmlspecialchars($row['maison_edition']); ?></td>
                                    <td><?php echo $row['nombre_exemplaire']; ?></td>
                                    <td>
                                        <?php if (!empty($row['image']) && file_exists($row['image'])): ?>
                                            <img src="<?php echo $row['image']; ?>" alt="Couverture" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                        <?php else: ?>
                                            <i class="fas fa-book" style="color: #95a5a6;"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a href="details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="btn btn-secondary btn-sm" 
                                                onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo addslashes($row['titre']); ?>', '<?php echo addslashes($row['auteur']); ?>', '<?php echo addslashes($row['description']); ?>', '<?php echo addslashes($row['maison_edition']); ?>', <?php echo $row['nombre_exemplaire']; ?>, '<?php echo addslashes($row['image'] ?? ''); ?>')"
                                                title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-results" style="padding: 40px; text-align: center;">
                        <i class="fas fa-book" style="font-size: 3rem; color: #bdc3c7; margin-bottom: 20px;"></i>
                        <h3 style="color: var(--primary-color); margin-bottom: 10px;">Aucun livre dans la base de données</h3>
                        <p style="color: var(--text-light); margin-bottom: 20px;">Commencez par ajouter votre premier livre !</p>
                        <button class="btn btn-primary" onclick="openAddModal()">
                            <i class="fas fa-plus"></i> Ajouter un livre
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div id="readers-section" class="tab-content">
            <div class="books-table">
                <?php if ($lecteurs_result && $lecteurs_result->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Inscrit le</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($lecteur = $lecteurs_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $lecteur['id']; ?></td>
                                    <td><?php echo htmlspecialchars($lecteur['nom']); ?></td>
                                    <td><?php echo htmlspecialchars($lecteur['prenom']); ?></td>
                                    <td><?php echo htmlspecialchars($lecteur['email']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($lecteur['date_inscription'])); ?></td>
                                    <td>
                                        <form method="POST" action="admin.php" class="role-form">
                                            <input type="hidden" name="action" value="update_role">
                                            <input type="hidden" name="user_id" value="<?php echo $lecteur['id']; ?>">
                                            <select name="role" onchange="this.form.submit()">
                                                <option value="user" <?php echo ($lecteur['role'] == 'user') ? 'selected' : ''; ?>>Utilisateur</option>
                                                <option value="admin" <?php echo ($lecteur['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-results" style="padding: 40px; text-align: center;">
                        <p>Aucun lecteur trouvé.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<!-- Modal Ajout -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-plus"></i> Ajouter un livre</h3>
            <button class="close-modal" onclick="closeModal('addModal')">&times;</button>
        </div>
        <form method="POST" action="admin.php" enctype="multipart/form-data" id="addForm">
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="form-control">
                    <label for="titre">Titre *</label>
                    <input type="text" id="titre" name="titre" required>
                </div>
                <div class="form-row">
                    <div class="form-control">
                        <label for="auteur">Auteur *</label>
                        <input type="text" id="auteur" name="auteur" required>
                    </div>
                    <div class="form-control">
                        <label for="maison_edition">Maison d'édition *</label>
                        <input type="text" id="maison_edition" name="maison_edition" required>
                    </div>
                </div>
                <div class="form-control">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-control">
                        <label for="nombre_exemplaire">Nombre d'exemplaires *</label>
                        <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" min="1" value="1" required>
                    </div>
                    <div class="form-control">
                        <label for="image">Image (facultatif)</label>
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this, 'addPreview')">
                        <div id="addPreview" class="image-preview"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Édition -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Modifier un livre</h3>
            <button class="close-modal" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form method="POST" action="admin.php" enctype="multipart/form-data" id="editForm">
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_id" name="id">
                <div class="form-control">
                    <label for="edit_titre">Titre *</label>
                    <input type="text" id="edit_titre" name="titre" required>
                </div>
                <div class="form-row">
                    <div class="form-control">
                        <label for="edit_auteur">Auteur *</label>
                        <input type="text" id="edit_auteur" name="auteur" required>
                    </div>
                    <div class="form-control">
                        <label for="edit_maison_edition">Maison d'édition *</label>
                        <input type="text" id="edit_maison_edition" name="maison_edition" required>
                    </div>
                </div>
                <div class="form-control">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" rows="4"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-control">
                        <label for="edit_nombre_exemplaire">Nombre d'exemplaires *</label>
                        <input type="number" id="edit_nombre_exemplaire" name="nombre_exemplaire" min="1" required>
                    </div>
                    <div class="form-control">
                        <label for="edit_image">Nouvelle image (facultatif)</label>
                        <input type="file" id="edit_image" name="image" accept="image/*" onchange="previewImage(this, 'editPreview')">
                        <div id="currentImage"></div>
                        <div id="editPreview" class="image-preview"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">Modifier</button>
            </div>
        </form>
    </div>
</div>

<!-- script  -->
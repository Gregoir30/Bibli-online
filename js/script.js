// Fonction d'initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les formulaires
    initForms();
    
    // Gestion de la recherche en temps réel (si nécessaire)
    initSearch();
});

// Initialiser les formulaires
function initForms() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                highlightInvalidFields(this);
            }
        });
    });
}

// Surligner les champs invalides
function highlightInvalidFields(form) {
    const invalidFields = form.querySelectorAll(':invalid');
    invalidFields.forEach(field => {
        field.style.borderColor = 'var(--accent-color)';
        
        field.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.style.borderColor = '';
            }
        });
    });
}

// Recherche en temps réel (exemple)
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            // Implémenter la recherche en temps réel si nécessaire
            console.log('Recherche:', this.value);
        });
    }
}

// Fonction pour afficher les notifications
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">&times;</button>
    `;
    
    // Style de base pour les notifications
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: var(--border-radius);
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-width: 300px;
        max-width: 400px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    if (type === 'success') {
        notification.style.backgroundColor = 'var(--success-color)';
    } else if (type === 'error') {
        notification.style.backgroundColor = 'var(--accent-color)';
    } else {
        notification.style.backgroundColor = 'var(--secondary-color)';
    }
    
    document.body.appendChild(notification);
    
    // Supprimer automatiquement après 5 secondes
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Animation pour les notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Gestion des confirmations de suppression
function confirmDelete(message = 'Êtes-vous sûr de vouloir supprimer cet élément ?') {
    return confirm(message);
}

// Fonction pour ajouter à la liste de lecture
function addToWishlist(bookId, bookTitle) {
    if (confirm(`Ajouter "${bookTitle}" à votre liste de lecture ?`)) {
        // Afficher un indicateur de chargement
        const button = document.querySelector('.btn-primary');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ajout en cours...';
        button.disabled = true;
        
        // Envoyer la requête AJAX
        fetch(`php/wishlist.php?action=add&book_id=${bookId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour l'interface
                    showNotification(data.message, 'success');
                    
                    // Mettre à jour le bouton
                    button.innerHTML = '<i class="fas fa-check"></i> Déjà dans votre liste';
                    button.className = 'btn btn-success';
                    button.onclick = null;
                    
                    // Ajouter le bouton "Retirer"
                    const removeBtn = document.createElement('a');
                    removeBtn.href = '#';
                    removeBtn.className = 'btn btn-danger';
                    removeBtn.innerHTML = '<i class="fas fa-times"></i> Retirer';
                    removeBtn.onclick = () => removeFromWishlist(data.wishlist_id || bookId, bookTitle);
                    
                    button.parentNode.appendChild(removeBtn);
                    
                    // Mettre à jour le compteur d'exemplaires
                    updateAvailabilityCount(-1);
                } else {
                    showNotification(data.message, 'error');
                    // Restaurer le bouton
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                showNotification('Erreur de connexion au serveur', 'error');
                // Restaurer le bouton
                button.innerHTML = originalText;
                button.disabled = false;
            });
    }
}

// Fonction pour retirer de la liste de lecture
function removeFromWishlist(itemId, bookTitle) {
    if (confirm(`Retirer "${bookTitle}" de votre liste de lecture ?`)) {
        // Envoyer la requête AJAX
        fetch(`php/wishlist.php?action=remove&item_id=${itemId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    
                    // Mettre à jour l'interface
                    const button = document.querySelector('.btn-success');
                    if (button) {
                        button.innerHTML = '<i class="fas fa-bookmark"></i> Ajouter à ma liste';
                        button.className = 'btn btn-primary';
                        button.onclick = () => addToWishlist(itemId, bookTitle);
                    }
                    
                    // Supprimer le bouton "Retirer"
                    const removeBtn = document.querySelector('.btn-danger');
                    if (removeBtn) {
                        removeBtn.remove();
                    }
                    
                    // Mettre à jour le compteur d'exemplaires
                    updateAvailabilityCount(1);
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                showNotification('Erreur de connexion au serveur', 'error');
            });
    }
}

// Fonction pour mettre à jour le compteur d'exemplaires
function updateAvailabilityCount(change) {
    const availabilityElement = document.querySelector('.availability-info span');
    if (availabilityElement) {
        const text = availabilityElement.textContent;
        const match = text.match(/(\d+)/);
        if (match) {
            const currentCount = parseInt(match[1]);
            const newCount = currentCount + change;
            
            if (newCount <= 0) {
                availabilityElement.innerHTML = '<i class="fas fa-ban"></i> Indisponible';
                // Désactiver le bouton d'ajout
                const addBtn = document.querySelector('.btn-primary');
                if (addBtn) {
                    addBtn.disabled = true;
                    addBtn.className = 'btn btn-disabled';
                }
            } else if (newCount < 3) {
                availabilityElement.textContent = `Seulement ${newCount} exemplaire(s) disponible(s)`;
            } else {
                availabilityElement.textContent = `${newCount} exemplaires disponibles`;
            }
            
            // Mettre à jour le badge de disponibilité
            updateAvailabilityBadge(newCount);
        }
    }
}

// Fonction pour mettre à jour le badge de disponibilité
function updateAvailabilityBadge(count) {
    const badge = document.querySelector('.badge-success, .badge-warning, .badge-danger');
    if (badge) {
        badge.classList.remove('badge-success', 'badge-warning', 'badge-danger');
        
        if (count <= 0) {
            badge.classList.add('badge-danger');
            badge.textContent = 'Épuisé';
        } else if (count < 3) {
            badge.classList.add('badge-warning');
            badge.textContent = 'Bientôt épuisé';
        } else {
            badge.classList.add('badge-success');
            badge.textContent = 'Disponible';
        }
    }
}

// Fonction pour afficher les notifications
function showNotification(message, type = 'info') {
    // Supprimer les notifications existantes
    const existingNotifications = document.querySelectorAll('.custom-notification');
    existingNotifications.forEach(notification => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    });
    
    // Créer la nouvelle notification
    const notification = document.createElement('div');
    notification.className = `custom-notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : (type === 'error' ? 'exclamation-circle' : 'info-circle')}"></i>
            <span>${message}</span>
        </div>
        <button onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    document.body.appendChild(notification);
    
    // Ajouter les styles si nécessaire
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            .custom-notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-width: 300px;
                max-width: 400px;
                z-index: 9999;
                animation: slideIn 0.3s ease;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
            
            .custom-notification.success {
                background-color: #2ecc71;
                border-left: 4px solid #27ae60;
            }
            
            .custom-notification.error {
                background-color: #e74c3c;
                border-left: 4px solid #c0392b;
            }
            
            .custom-notification.info {
                background-color: #3498db;
                border-left: 4px solid #2980b9;
            }
            
            .custom-notification.warning {
                background-color: #f39c12;
                border-left: 4px solid #d35400;
            }
            
            .notification-content {
                display: flex;
                align-items: center;
                gap: 10px;
                flex: 1;
            }
            
            .custom-notification button {
                background: none;
                border: none;
                color: white;
                cursor: pointer;
                font-size: 1rem;
                padding: 0;
                margin-left: 15px;
            }
            
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Supprimer automatiquement après 5 secondes
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger-menu');
    const mobileNav = document.querySelector('.mobile-nav');

    if (hamburger && mobileNav) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            mobileNav.classList.toggle('active');
        });
    }
});
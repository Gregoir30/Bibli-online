// Gestion de la recherche avancée
class SearchManager {
    constructor() {
        this.searchInput = document.getElementById('searchInput');
        this.resultsContainer = document.getElementById('searchResults');
        this.searchForm = document.getElementById('searchForm');
        
        if (this.searchInput) {
            this.init();
        }
    }
    
    init() {
        // Recherche en temps réel
        this.searchInput.addEventListener('input', this.debounce(() => {
            this.performSearch(this.searchInput.value);
        }, 300));
        
        // Gestion de la soumission du formulaire
        if (this.searchForm) {
            this.searchForm.addEventListener('submit', (e) => {
                // La soumission normale est gérée par l'action du formulaire
                // On ne fait qu'effacer les résultats AJAX
                if (this.resultsContainer) {
                    this.resultsContainer.style.display = 'none';
                }
            });
        }
        
        // Cacher les résultats quand on clique ailleurs
        document.addEventListener('click', (e) => {
            if (this.resultsContainer && 
                !this.resultsContainer.contains(e.target) && 
                !this.searchInput.contains(e.target)) {
                this.resultsContainer.style.display = 'none';
            }
        });
        
        // Gérer les touches spéciales
        this.searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (this.resultsContainer) {
                    this.resultsContainer.style.display = 'none';
                }
            }
        });
    }
    
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    async performSearch(query) {
        if (!this.resultsContainer) {
            console.error('Conteneur de résultats introuvable');
            return;
        }
        
        if (query.length < 2) {
            this.resultsContainer.innerHTML = '';
            this.resultsContainer.style.display = 'none';
            return;
        }
        
        try {
            // Afficher un indicateur de chargement
            this.resultsContainer.innerHTML = `
                <div class="search-loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    <span>Recherche en cours...</span>
                </div>
            `;
            this.resultsContainer.style.display = 'block';
            
            // Récupérer le type de recherche sélectionné
            const searchType = document.querySelector('input[name="searchType"]:checked')?.value || 'all';
            
            // Effectuer la recherche via AJAX
            const response = await fetch(`php/crud.php?action=search&q=${encodeURIComponent(query)}&type=${searchType}`);
            
            if (!response.ok) {
                throw new Error(`Erreur HTTP: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.displayResults(data.data, query);
            } else {
                this.displayError(data.message || 'Erreur lors de la recherche');
            }
        } catch (error) {
            console.error('Erreur lors de la recherche:', error);
            this.displayError('Erreur de connexion au serveur');
        }
    }
    
    displayResults(books, query) {
        if (!this.resultsContainer) return;
        
        if (!books || books.length === 0) {
            this.resultsContainer.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <p>Aucun résultat trouvé</p>
                    <p class="search-tip">Essayez avec d'autres mots-clés</p>
                </div>
            `;
            return;
        }
        
        let html = `
            <div class="search-results-header">
                <h3>${books.length} résultat(s) trouvé(s)</h3>
                <button class="close-results" onclick="this.closest('.search-results').style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="search-results-list">
        `;
        
        // Limiter à 10 résultats pour l'AJAX
        const limitedBooks = books.slice(0, 10);
        
        limitedBooks.forEach(book => {
            const highlightedTitle = this.highlightText(book.titre, query);
            const highlightedAuthor = this.highlightText(book.auteur, query);
            const highlightedEdition = this.highlightText(book.maison_edition, query);
            
            html += `
                <div class="search-result-item" data-book-id="${book.id}">
                    <div class="result-item-cover">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="result-item-content">
                        <h4>${highlightedTitle}</h4>
                        <p class="result-author">
                            <i class="fas fa-user"></i> ${highlightedAuthor}
                        </p>
                        <p class="result-meta">
                            <span><i class="fas fa-building"></i> ${highlightedEdition}</span>
                            <span><i class="fas fa-copy"></i> ${book.nombre_exemplaire} exemplaire(s)</span>
                        </p>
                    </div>
                    <div class="result-item-actions">
                        <a href="details.php?id=${book.id}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                    </div>
                </div>
            `;
        });
        
        if (books.length > 10) {
            html += `
                <div class="search-more-results">
                    <a href="results.php?query=${encodeURIComponent(query)}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-external-link-alt"></i> Voir tous les résultats (${books.length})
                    </a>
                </div>
            `;
        }
        
        html += '</div>';
        this.resultsContainer.innerHTML = html;
    }
    
    displayError(message) {
        if (!this.resultsContainer) return;
        
        this.resultsContainer.innerHTML = `
            <div class="search-error">
                <i class="fas fa-exclamation-circle"></i>
                <p>${message}</p>
                <button onclick="this.closest('.search-results').style.display='none'">
                    Fermer
                </button>
            </div>
        `;
    }
    
    highlightText(text, query) {
        if (!text || !query) return this.escapeHtml(text);
        
        const escapedText = this.escapeHtml(text);
        const escapedQuery = this.escapeHtml(query);
        
        const regex = new RegExp(`(${escapedQuery.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
        return escapedText.replace(regex, '<mark class="search-highlight">$1</mark>');
    }
    
    escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Initialiser la recherche lorsque la page est chargée
document.addEventListener('DOMContentLoaded', () => {
    // Vérifier si les éléments nécessaires existent
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchForm');
    
    if (searchInput || searchForm) {
        new SearchManager();
    }
    
    // Ajouter des styles pour les résultats de recherche
    const style = document.createElement('style');
    style.textContent = `
        .search-input-wrapper {
            position: relative;
            display: flex;
        }
        
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            max-height: 500px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            margin-top: 5px;
        }
        
        .search-results-header {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1;
        }
        
        .search-results-header h3 {
            margin: 0;
            font-size: 0.9rem;
            color: #666;
            font-weight: 600;
        }
        
        .close-results {
            background: none;
            border: none;
            color: #95a5a6;
            cursor: pointer;
            padding: 5px;
            font-size: 0.9rem;
        }
        
        .close-results:hover {
            color: #e74c3c;
        }
        
        .search-results-list {
            padding: 0;
        }
        
        .search-result-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s;
            gap: 12px;
        }
        
        .search-result-item:hover {
            background-color: #f8f9fa;
        }
        
        .search-result-item:last-child {
            border-bottom: none;
        }
        
        .result-item-cover {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3498db, #2c3e50);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .result-item-content {
            flex: 1;
            min-width: 0;
        }
        
        .result-item-content h4 {
            margin: 0 0 5px 0;
            color: #2c3e50;
            font-size: 0.95rem;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .result-author {
            margin: 0 0 5px 0;
            color: #7f8c8d;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .result-author i {
            font-size: 0.8rem;
        }
        
        .result-meta {
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.8rem;
            color: #95a5a6;
        }
        
        .result-meta span {
            display: flex;
            align-items: center;
            gap: 3px;
        }
        
        .result-meta i {
            font-size: 0.8rem;
        }
        
        .result-item-actions {
            flex-shrink: 0;
        }
        
        .search-highlight {
            background-color: #FFEB3B;
            padding: 1px 3px;
            border-radius: 3px;
            color: #333;
            font-weight: bold;
        }
        
        .search-loading {
            padding: 30px;
            text-align: center;
            color: #7f8c8d;
        }
        
        .search-loading i {
            font-size: 1.5rem;
            margin-bottom: 10px;
            display: block;
            color: #3498db;
        }
        
        .search-loading span {
            font-size: 0.9rem;
        }
        
        .no-results {
            padding: 30px;
            text-align: center;
            color: #7f8c8d;
        }
        
        .no-results i {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
            color: #bdc3c7;
        }
        
        .search-tip {
            font-size: 0.85rem;
            margin-top: 10px;
            color: #95a5a6;
        }
        
        .search-error {
            padding: 20px;
            text-align: center;
            color: #e74c3c;
        }
        
        .search-error i {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }
        
        .search-error button {
            margin-top: 10px;
            padding: 5px 15px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .search-more-results {
            padding: 15px;
            text-align: center;
            border-top: 1px solid #eee;
        }
        
        /* Scrollbar personnalisée */
        .search-results::-webkit-scrollbar {
            width: 6px;
        }
        
        .search-results::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 0 8px 8px 0;
        }
        
        .search-results::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .search-results::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    `;
    document.head.appendChild(style);
});

// Fonction globale pour mettre en évidence les termes de recherche
function highlightText(text, query) {
    if (!text || !query) return text;
    
    const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
    return text.replace(regex, '<mark class="search-highlight">$1</mark>');
}

// Gestion des erreurs globales
window.addEventListener('error', function(e) {
    console.error('Erreur JavaScript:', e.error);
});

// Exporter pour une utilisation globale
window.SearchManager = SearchManager;
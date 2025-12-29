document.addEventListener('DOMContentLoaded', function() {
    // Partage sur les réseaux sociaux
    const shareOnFacebook = () => {
        const url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}`;
        window.open(url, '_blank', 'width=600,height=400');
    };

    const shareOnTwitter = () => {
        const text = document.title;
        const url = `https://twitter.com/intent/tweet?url=${encodeURIComponent(window.location.href)}&text=${encodeURIComponent(text)}`;
        window.open(url, '_blank', 'width=600,height=400');
    };

    const shareOnWhatsApp = () => {
        const text = `${document.title} - ${window.location.href}`;
        const url = `https://api.whatsapp.com/send?text=${encodeURIComponent(text)}`;
        window.open(url, '_blank');
    };

    const shareByEmail = () => {
        const subject = document.title;
        const body = `Je pensais que ce livre pourrait t'intéresser : ${window.location.href}`;
        const url = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
        window.location.href = url;
    };

    const copyLink = () => {
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Lien copié dans le presse-papiers !');
        }).catch(err => {
            console.error('Erreur lors de la copie du lien :', err);
            alert('Impossible de copier le lien.');
        });
    };

    // Attacher les événements aux boutons de partage
    document.querySelector('.share-btn.facebook')?.addEventListener('click', shareOnFacebook);
    document.querySelector('.share-btn.twitter')?.addEventListener('click', shareOnTwitter);
    document.querySelector('.share-btn.whatsapp')?.addEventListener('click', shareOnWhatsApp);
    document.querySelector('.share-btn.email')?.addEventListener('click', shareByEmail);
    document.querySelector('.share-btn.copy')?.addEventListener('click', copyLink);

    // Logique pour la liste de lecture
    const addToWishlist = (bookId) => {
        // Logique pour ajouter à la liste de lecture (AJAX)
        // ...
    };

    const removeFromWishlist = (bookId) => {
        // Logique pour retirer de la liste de lecture (AJAX)
        // ...
    };

    // Confirmation de suppression pour l'admin
    const confirmDelete = (bookId) => {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce livre ? Cette action est irréversible.')) {
            window.location.href = `delete.php?id=${bookId}`;
        }
    };

    // Attacher les événements aux boutons d'action
    const addBtn = document.getElementById('addToWishlistBtn');
    if (addBtn) {
        addBtn.addEventListener('click', () => addToWishlist(addBtn.dataset.bookId));
    }

    const removeBtn = document.getElementById('removeFromWishlistBtn');
    if (removeBtn) {
        removeBtn.addEventListener('click', () => removeFromWishlist(removeBtn.dataset.bookId));
    }

    const deleteBtn = document.getElementById('deleteBookBtn');
    if (deleteBtn) {
        deleteBtn.addEventListener('click', () => confirmDelete(deleteBtn.dataset.bookId));
    }

    // Animation de la couverture
    const cover = document.querySelector('.book-cover-large');
    if (cover) {
        cover.addEventListener('mousemove', (e) => {
            const rect = cover.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const rotateX = (y / rect.height - 0.5) * -20; // Rotation sur l'axe X
            const rotateY = (x / rect.width - 0.5) * 20;   // Rotation sur l'axe Y
            cover.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.05, 1.05, 1.05)`;
        });

        cover.addEventListener('mouseleave', () => {
            cover.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
        });
    }
});
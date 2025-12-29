function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
    document.getElementById('addForm').reset();
    document.getElementById('addPreview').innerHTML = '';
}

function openEditModal(id, titre, auteur, description, edition, exemplaires, image) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_titre').value = titre;
    document.getElementById('edit_auteur').value = auteur;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_maison_edition').value = edition;
    document.getElementById('edit_nombre_exemplaire').value = exemplaires;
    
    // Afficher l'image actuelle
    const currentImageDiv = document.getElementById('currentImage');
    if (image) {
        currentImageDiv.innerHTML = `
            <p style="font-size: 0.9rem; color: #7f8c8d; margin-bottom: 5px;">
                <i class="fas fa-image"></i> Image actuelle:
            </p>
            <img src="../${image}" alt="Image actuelle" style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px;">
        `;
    } else {
        currentImageDiv.innerHTML = `
            <p style="font-size: 0.9rem; color: #7f8c8d;">
                <i class="fas fa-ban"></i> Aucune image
            </p>
        `;
    }
    
    // Réinitialiser l'aperçu de la nouvelle image
    document.getElementById('editPreview').innerHTML = '';
    
    document.getElementById('editModal').style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Prévisualisation d'image
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.maxWidth = '200px';
            preview.appendChild(img);
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Fermer la modal en cliquant à l'extérieur
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}

// Fermer avec la touche Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal('addModal');
        closeModal('editModal');
    }
});

// Validation des formulaires
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let valid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#e74c3c';
                    
                    setTimeout(() => {
                        field.style.borderColor = '';
                    }, 2000);
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires (*)');
            }
        });
    });
});


function openTab(evt, tabName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tab-link");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.addEventListener("DOMContentLoaded", function() {
    if(document.querySelector(".tab-link.active")){
        document.querySelector(".tab-link.active").click();
    }
});
// Gestion des onglets
document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetTab = this.dataset.tab;

            // Retirer les classes actives
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            // Ajouter les classes actives
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });

    // Gestion du bouton de copie
    const copyBtn = document.getElementById('copyBtn');
    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            const shareLink = document.getElementById('shareLink');
            shareLink.select();
            document.execCommand('copy');

            // Animation de feedback
            this.textContent = '✓ Copié !';
            this.style.background = 'var(--success)';
            setTimeout(() => {
                this.textContent = 'Copier';
                this.style.background = '';
            }, 2000);
        });
    }

    // Gestion du modal
    const modal = document.getElementById('itemModal');
    const addBtn = document.getElementById('addItemBtn');
    const closeBtn = document.querySelector('.close');
    const cancelBtn = document.getElementById('cancelBtn');
    const itemForm = document.getElementById('itemForm');

    if (addBtn) {
        addBtn.addEventListener('click', function() {
            openModal();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            closeModal();
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            closeModal();
        });
    }

    // Fermer le modal en cliquant en dehors
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Gestion de la soumission du formulaire
    if (itemForm) {
        itemForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const itemId = document.getElementById('itemId').value;

            if (itemId) {
                formData.append('action', 'edit');
                formData.append('item_id', itemId);
            } else {
                formData.append('action', 'add');
            }

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Erreur : ' + data.message);
                }
            })
            .catch(error => {
                alert('Erreur lors de la requête');
                console.error('Error:', error);
            });
        });
    }

    // Boutons d'édition
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const itemId = this.dataset.id;
            loadItemForEdit(itemId);
        });
    });

    // Boutons de suppression
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                const itemId = this.dataset.id;
                deleteItem(itemId);
            }
        });
    });
});

// Fonction pour ouvrir le modal en mode ajout
function openModal(mode = 'add') {
    const modal = document.getElementById('itemModal');
    const modalTitle = document.getElementById('modalTitle');
    const form = document.getElementById('itemForm');

    if (mode === 'add') {
        modalTitle.textContent = 'Ajouter un souhait';
        form.reset();
        document.getElementById('itemId').value = '';
    }

    modal.style.display = 'block';
    setTimeout(() => {
        modal.style.opacity = '1';
    }, 10);
}

// Fonction pour fermer le modal
function closeModal() {
    const modal = document.getElementById('itemModal');
    modal.style.opacity = '0';
    setTimeout(() => {
        modal.style.display = 'none';
    }, 300);
}

// Fonction pour charger un item pour édition
function loadItemForEdit(itemId) {
    fetch(`api.php?action=get&item_id=${itemId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const item = data.item;
                document.getElementById('modalTitle').textContent = 'Modifier le souhait';
                document.getElementById('itemId').value = item.id;
                document.getElementById('itemName').value = item.name || '';
                document.getElementById('itemDescription').value = item.description || '';
                document.getElementById('itemPhoto').value = item.photo || '';
                document.getElementById('itemPrice').value = item.price || '';
                document.getElementById('itemLink').value = item.link || '';

                openModal('edit');
            } else {
                alert('Erreur lors du chargement de l\'élément');
            }
        })
        .catch(error => {
            alert('Erreur lors de la requête');
            console.error('Error:', error);
        });
}

// Fonction pour supprimer un item
function deleteItem(itemId) {
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('item_id', itemId);

    fetch('api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Animation de suppression
            const itemCard = document.querySelector(`[data-item-id="${itemId}"]`);
            if (itemCard) {
                itemCard.style.transform = 'scale(0)';
                itemCard.style.opacity = '0';
                setTimeout(() => {
                    location.reload();
                }, 300);
            }
        } else {
            alert('Erreur : ' + data.message);
        }
    })
    .catch(error => {
        alert('Erreur lors de la requête');
        console.error('Error:', error);
    });
}

// Animation au scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.item-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(card);
});

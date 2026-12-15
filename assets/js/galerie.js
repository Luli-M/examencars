// Gestion de la galerie d'images dans le formulaire "Ajouter / Modifier une voiture".
// On écoute les clics sur tout le document (délégation) : ça marche même si
// les boutons sont ajoutés après le chargement de la page.

document.addEventListener('click', (event) => {
    // Bouton "Ajouter une image"
    const addButton = event.target.closest('#add-image');
    if (addButton) {
        // Le conteneur généré par Symfony (id = nomDuForm_images) qui porte le data-prototype
        const collection = document.querySelector('#voiture_images');
        const counter = document.querySelector('#widgets-counter');
        if (!collection || !counter) return;

        const index = parseInt(counter.value, 10) || 0;
        // On remplace __name__ par un numéro unique pour ce nouveau bloc
        const html = collection.dataset.prototype.replace(/__name__/g, index);
        collection.insertAdjacentHTML('beforeend', html);
        counter.value = index + 1;
        return;
    }

    // Bouton "Supprimer" d'une image
    const deleteButton = event.target.closest('[data-action="delete"]');
    if (deleteButton) {
        const block = document.querySelector(deleteButton.dataset.target);
        if (block) block.remove();
    }
});

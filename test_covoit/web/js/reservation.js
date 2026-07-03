// Chemin du fichier : ./web/js/reservation.js
// Gestionnaire de calcul dynamique pour la réservation

document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si nous sommes sur la page de réservation
    const nbPlacesInput = document.getElementById('nb-places-input');
    const coutTotalInput = document.getElementById('cout-total-input');
    const coutTotalDisplay = document.getElementById('cout-total-display');
    const detailsCalcul = document.getElementById('details-calcul');
    
    // Si les éléments n'existent pas, nous ne sommes pas sur la page de réservation
    if (!nbPlacesInput || !coutTotalInput) {
        return;
    }
    
    console.log('🔄 Module de réservation chargé - Calcul dynamique activé');
    
    // Récupérer les variables PHP passées via data-attributes
    const reservationContainer = document.querySelector('.reservation-create');
    const prixParPassager = reservationContainer ? parseFloat(reservationContainer.dataset.prixParPassager) : 0;
    const tarif = reservationContainer ? parseFloat(reservationContainer.dataset.tarif) : 0;
    const distance = reservationContainer ? parseFloat(reservationContainer.dataset.distance) : 0;
    const placesMax = reservationContainer ? parseInt(reservationContainer.dataset.placesMax) : 1;
    
    // Fonction pour mettre à jour le coût total
    function updateCoutTotal() {
        const nbPlaces = parseInt(nbPlacesInput.value) || 1;
        
        // Validation : ne pas dépasser le maximum
        if (nbPlaces > placesMax) {
            nbPlacesInput.value = placesMax;
            // Déclencher un événement pour forcer la mise à jour
            nbPlacesInput.dispatchEvent(new Event('input'));
            return;
        }
        if (nbPlaces < 1) {
            nbPlacesInput.value = 1;
            nbPlacesInput.dispatchEvent(new Event('input'));
            return;
        }
        
        // Calcul du coût total
        const coutTotal = prixParPassager * nbPlaces;
        
        // Mise à jour des affichages
        if (coutTotalInput) {
            coutTotalInput.value = coutTotal.toFixed(2) + ' €';
        }
        
        if (coutTotalDisplay) {
            coutTotalDisplay.textContent = coutTotal.toFixed(2) + ' €';
        }
        
        // Détails du calcul
        if (detailsCalcul) {
            detailsCalcul.innerHTML = 
                nbPlaces + ' place(s) × ' + tarif.toFixed(2) + ' €/km × ' + distance + ' km';
        }
        
        // Ajouter une classe pour l'animation
        if (coutTotalDisplay) {
            coutTotalDisplay.classList.add('price-updated');
            setTimeout(() => {
                coutTotalDisplay.classList.remove('price-updated');
            }, 500);
        }
    }
    
    // Événement sur le champ nombre de places
    nbPlacesInput.addEventListener('input', updateCoutTotal);
    
    // Événements supplémentaires pour les flèches haut/bas
    nbPlacesInput.addEventListener('change', updateCoutTotal);
    
    // Événement pour le clavier
    nbPlacesInput.addEventListener('keyup', function(e) {
        if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
            updateCoutTotal();
        }
    });
    
    // Initialisation
    updateCoutTotal();
    
    // Notification de succès
    console.log('✅ Module de réservation initialisé avec succès');
    
    // Ajouter un style pour l'animation
    const style = document.createElement('style');
    style.textContent = `
        .price-updated {
            animation: pricePulse 0.5s ease-in-out;
        }
        
        @keyframes pricePulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        #nb-places-input:focus {
            border-color: #81c784;
            box-shadow: 0 0 0 0.2rem rgba(129, 199, 132, 0.25);
        }
    `;
    document.head.appendChild(style);
});
/** Formulaire de vente (ancienne version pompe) — calcule automatiquement la quantité et le montant à partir des index compteur. */
document.addEventListener('DOMContentLoaded', function () {
    // Récupère les données de chaque pompe depuis les attributs data des options
    const pumpOptions = Array.from(document.querySelectorAll('#pompe_id option'))
        .filter(option => option.value !== '')
        .map(option => ({
            id: option.value,
            produit: option.dataset.produit,
            prix: parseFloat(option.dataset.prix || '0'),
            stock: parseFloat(option.dataset.stock || '0'),
        }));

    const pompeSelect = document.getElementById('pompe_id');
    const produitLabel = document.getElementById('produit_label');
    const prixUnitaire = document.getElementById('prix_unitaire');
    const stockDisponible = document.getElementById('stock_disponible');
    const indexDepartInput = document.getElementById('index_depart');
    const indexArriveeInput = document.getElementById('index_arrivee');
    const quantiteCalcInput = document.getElementById('quantite_calc');
    const montantInput = document.getElementById('montant');

    // Met à jour les champs produit, prix, stock et montant selon la pompe sélectionnée
    function updateSaleFields() {
        const selected = pumpOptions.find(item => item.id === pompeSelect.value);

        console.log('Pompe sélectionnée:', selected); // Débogage pour gérant

        if (selected) {
            produitLabel.value = selected.produit;
            prixUnitaire.value = selected.prix.toFixed(2);
            stockDisponible.value = selected.stock.toFixed(2);
        } else {
            produitLabel.value = '';
            prixUnitaire.value = '';
            stockDisponible.value = '';
        }

        const indexDepart = parseFloat(indexDepartInput.value) || 0;
        const indexArrivee = parseFloat(indexArriveeInput.value) || 0;
        const quantite = indexArrivee - indexDepart;
        quantiteCalcInput.value = quantite > 0 ? quantite.toFixed(2) + ' L' : '';

        let total = 0;
        if (selected && quantite > 0) {
            total = quantite * selected.prix;
            console.log('Calcul:', {quantite, prix: selected.prix, total}); // Débogage
        } else if (quantite <= 0) {
            console.warn('Quantité invalide:', quantite);
        } else {
            console.warn('Aucune pompe sélectionnée ou prix=0');
        }

        // Affichage formaté FCFA même pour gérant
        montantInput.value = total > 0 ? total.toLocaleString('fr-FR') + ' FCFA' : '0 FCFA';
    }

    pompeSelect.addEventListener('change', updateSaleFields);
    indexDepartInput.addEventListener('input', updateSaleFields);
    indexArriveeInput.addEventListener('input', updateSaleFields);
    updateSaleFields();
});

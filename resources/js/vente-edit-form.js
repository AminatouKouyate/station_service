/** Formulaire de modification de vente (pompe) — recalcule le montant lors du changement de pompe ou de quantité. */
document.addEventListener('DOMContentLoaded', function () {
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
    const quantiteInput = document.getElementById('quantite');
    const montantInput = document.getElementById('montant');

    // Met à jour les champs selon la pompe sélectionnée et recalcule le montant
    function updateSaleFields() {
        const selected = pumpOptions.find(item => item.id === pompeSelect.value);

        if (selected) {
            produitLabel.value = selected.produit;
            prixUnitaire.value = selected.prix.toFixed(2);
            stockDisponible.value = selected.stock.toFixed(2);
        } else {
            produitLabel.value = '';
            // prixUnitaire.value = '';
            stockDisponible.value = '';
        }

        const quantity = parseFloat(quantiteInput.value) || 0;
        const price = parseFloat(prixUnitaire.value) || 0;
        const total = quantity * price;
        montantInput.value = total > 0 ? total.toFixed(2) : '';
    }

    pompeSelect.addEventListener('change', updateSaleFields);
    quantiteInput.addEventListener('input', updateSaleFields);
    updateSaleFields();
});

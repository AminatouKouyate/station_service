/** Formulaire de validation d'approvisionnement — affiche le montant total estimé en temps réel lors de la saisie du prix unitaire. */
document.addEventListener('DOMContentLoaded', function() {
    var prixInput = document.getElementById('prix_unitaire');
    var montantEl = document.getElementById('montant-total');
    var qty = parseFloat(prixInput.dataset.quantite) || 0;

    prixInput.addEventListener('input', function() {
        var prix = parseFloat(this.value) || 0;
        montantEl.textContent = new Intl.NumberFormat('fr-FR').format(Math.round(qty * prix));
    });
});

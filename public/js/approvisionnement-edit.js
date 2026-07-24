/** Formulaire de modification d'approvisionnement — calcule automatiquement le montant total (quantité × prix unitaire). */
document.addEventListener('DOMContentLoaded', function() {
    const qte = document.getElementById('quantite');
    const pu = document.getElementById('prix_unitaire');
    const total = document.getElementById('montant_total');

    function calculer() {
        const montant = (parseFloat(qte.value) || 0) * (parseFloat(pu.value) || 0);
        total.value = montant.toLocaleString('fr-FR') + ' FCFA';
    }

    qte.addEventListener('input', calculer);
    pu.addEventListener('input', calculer);
    calculer();
});

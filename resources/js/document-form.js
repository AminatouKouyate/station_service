/** Formulaire de document — gestion lignes + calcul montants.
 * Règle métier : un bon de commande (type=bon_commande) ne doit pas contenir de prix.
 * - pour bon_commande : prix_unitaire forcé à 0 (hidden)
 * - le calcul montant/total n'est fait que si ce n'est pas bon_commande
 */
document.addEventListener('DOMContentLoaded', function () {
    const documentFormEl = document.getElementById('document-form');
    const isGerant = documentFormEl?.dataset.isGerant === 'true';
    const docType = documentFormEl?.dataset.docType;

    const isBonCommande = docType === 'bon_commande';

    const addBtn = document.getElementById('add-ligne');
    const lignesBody = document.getElementById('lignes-body');
    if (!addBtn || !lignesBody) return;

    let ligneIndex = lignesBody.querySelectorAll('.ligne-row').length || 1;

    function calculateTotal() {
        const totalEl = document.getElementById('total-montant');
        if (!totalEl) return;

        let total = 0;
        document.querySelectorAll('.ligne-row').forEach(function (row) {
            const qteEl = row.querySelector('.ligne-qte');
            const puEl = row.querySelector('.ligne-pu');

            const qte = qteEl ? (parseFloat(qteEl.value) || 0) : 0;
            const pu = puEl ? (parseFloat(puEl.value) || 0) : 0;

            total += qte * pu;
        });

        totalEl.textContent = total.toLocaleString('fr-FR') + ' FCFA';
    }

    addBtn.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.className = 'ligne-row';

        let html = `
            <td><input type="text" name="lignes[${ligneIndex}][designation]" class="form-control" required></td>
            <td><input type="number" name="lignes[${ligneIndex}][quantite]" class="form-control ligne-qte" step="0.01" min="0.01" required></td>
        `;

        // Règle métier : bon de commande sans prix
        if (isBonCommande) {
            html += `<input type="hidden" name="lignes[${ligneIndex}][prix_unitaire]" value="0">`;
        } else if (!isGerant) {
            html += `
                <td><input type="number" name="lignes[${ligneIndex}][prix_unitaire]" class="form-control ligne-pu" step="0.01" min="0" required></td>
                <td><input type="text" class="form-control ligne-montant" readonly></td>
            `;
        } else {
            // mode "gérant" : masquer prix côté UI (serveur est déjà sûr pour bon_commande)
            html += `<input type="hidden" name="lignes[${ligneIndex}][prix_unitaire]" value="0">`;
        }

        html += `
            <td>
                <button type="button" class="btn btn-sm btn-danger remove-ligne">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;

        tr.innerHTML = html;
        lignesBody.appendChild(tr);
        ligneIndex++;

        if (!isBonCommande && !isGerant) calculateTotal();
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-ligne');
        if (!btn) return;

        const rows = document.querySelectorAll('.ligne-row');
        if (rows.length <= 1) return;

        btn.closest('.ligne-row').remove();

        if (!isBonCommande && !isGerant) calculateTotal();
    });

    document.addEventListener('input', function (e) {
        if (isBonCommande || isGerant) return;

        if (!(e.target.classList.contains('ligne-qte') || e.target.classList.contains('ligne-pu'))) return;

        const row = e.target.closest('.ligne-row');
        if (!row) return;

        const qte = parseFloat(row.querySelector('.ligne-qte')?.value) || 0;
        const pu = parseFloat(row.querySelector('.ligne-pu')?.value) || 0;

        const montantEl = row.querySelector('.ligne-montant');
        if (montantEl) {
            montantEl.value = (qte * pu).toLocaleString('fr-FR') + ' FCFA';
        }

        calculateTotal();
    });

    // Initialisation : si calcul montant/total est actif
    if (!isBonCommande && !isGerant) calculateTotal();
});

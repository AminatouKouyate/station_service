/** Formulaire de création de vente (Pompiste) — affiche le stock, le prix unitaire et calcule le montant total. */
document.addEventListener('DOMContentLoaded', function() {
    var formEl = document.getElementById('pompiste-vente-form');
    var stockData = JSON.parse(formEl.dataset.stockData);
    var stationEl = document.getElementById('station_id');
    var produitEl = document.getElementById('produit_id');
    var stockEl = document.getElementById('stock_dispo');
    var prixEl = document.getElementById('prix_unit');
    var qteEl = document.getElementById('quantite');
    var totalEl = document.getElementById('montant_total');

    function update() {
        var s = stationEl.value, p = produitEl.value;
        var info = (stockData[s] && stockData[s][p]) ? stockData[s][p] : null;
        stockEl.value = info ? info.stock + ' L' : '—';
        prixEl.value = info ? info.prix_vente + ' FCFA' : '—';
        var prix = info ? info.prix_vente : 0;
        var qte = parseFloat(qteEl.value) || 0;
        totalEl.value = (prix * qte).toLocaleString('fr-FR') + ' FCFA';
    }

    stationEl.addEventListener('change', update);
    produitEl.addEventListener('change', update);
    qteEl.addEventListener('input', update);
    update();
});

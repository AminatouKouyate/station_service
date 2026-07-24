/** Formulaire de création de vente (station + citerne). */
document.addEventListener('DOMContentLoaded', function() {
    var formEl = document.getElementById('vente-station-form');
    if (formEl) {
        var stockData = JSON.parse(formEl.dataset.stockData);
        var sEl = document.getElementById('station_id');
        var pEl = document.getElementById('produit_id');
        var sdEl = document.getElementById('stock_dispo');
        var puEl = document.getElementById('prix_unit');
        var qEl = document.getElementById('quantite');
        var tEl = document.getElementById('montant_total');

        function upd() {
            var i = (stockData[sEl.value] || {})[pEl.value];
            sdEl.value = i ? i.stock + ' L' : '—';
            puEl.value = i ? i.prix_vente + ' FCFA' : '—';
            tEl.value = ((i ? i.prix_vente : 0) * (parseFloat(qEl.value) || 0)).toLocaleString('fr-FR') + ' FCFA';
        }

        sEl.addEventListener('change', upd);
        pEl.addEventListener('change', upd);
        qEl.addEventListener('input', upd);
        upd();
    }

    var citSel = document.getElementById('citerne_id');
    if (!citSel) {
        return;
    }

    var citQ = document.getElementById('cit_qte');
    var citPrix = document.getElementById('cit_prix');
    var citM = document.getElementById('cit_montant');
    var citInfo = document.getElementById('cit_info');
    var citPrixAppro = document.getElementById('cit_prix_appro');
    var citPrixCat = document.getElementById('cit_prix_cat');
    var venteEntiere = document.getElementById('vente_entiere');
    var transfertStation = document.getElementById('transfert_station');
    var citStationWrap = document.getElementById('cit_station_wrap');
    var citStationId = document.getElementById('cit_station_id');

    if (transfertStation && citStationWrap) {
        transfertStation.addEventListener('change', function() {
            citStationWrap.style.display = transfertStation.checked ? 'block' : 'none';
            if (citStationId) {
                if (transfertStation.checked) {
                    citStationId.setAttribute('required', 'required');
                } else {
                    citStationId.removeAttribute('required');
                    citStationId.value = '';
                }
            }
        });
    }

    function fmt(n) {
        return Number(n).toLocaleString('fr-FR');
    }

    function citUpd() {
        var o = citSel.selectedOptions[0];
        if (!o || !o.value) {
            citInfo.textContent = '';
            citM.value = '';
            return;
        }

        var stock = parseFloat(o.dataset.stock) || 0;
        var produit = o.dataset.produit || '';
        var prixAppro = o.dataset.prixAppro ? parseFloat(o.dataset.prixAppro) : null;
        var prixCat = parseFloat(o.dataset.prixCatalogue) || 0;

        citInfo.textContent = produit + ' — ' + fmt(stock) + ' L disponibles dans la citerne';
        citPrixAppro.textContent = prixAppro !== null && !isNaN(prixAppro) ? fmt(prixAppro) + ' FCFA/L' : '—';
        citPrixCat.textContent = prixCat ? fmt(prixCat) + ' FCFA/L' : '—';

        if (!citPrix.value && prixCat) {
            citPrix.value = prixCat;
        }

        if (venteEntiere && venteEntiere.checked) {
            citQ.value = stock;
            citQ.readOnly = true;
            citQ.removeAttribute('required');
        } else {
            citQ.readOnly = false;
            citQ.setAttribute('required', 'required');
        }

        var p = parseFloat(citPrix.value) || 0;
        var q = parseFloat(citQ.value) || 0;
        citM.value = fmt(p * q) + ' FCFA';
    }

    citSel.addEventListener('change', citUpd);
    citQ.addEventListener('input', citUpd);
    citPrix.addEventListener('input', citUpd);
    if (venteEntiere) {
        venteEntiere.addEventListener('change', citUpd);
    }
    citUpd();
});

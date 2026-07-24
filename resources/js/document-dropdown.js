/** Menu déroulant "Nouveau document" — affiche/masque le menu de choix du type de document. */
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('btn-nouveau-doc').addEventListener('click', function (e) {
        e.stopPropagation();
        var menu = document.getElementById('menu-nouveau-doc');
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    });

    document.addEventListener('click', function () {
        document.getElementById('menu-nouveau-doc').style.display = 'none';
    });
});

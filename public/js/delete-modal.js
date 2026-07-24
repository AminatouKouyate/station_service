/** Modal de confirmation de suppression — intercepte les clics sur les boutons .btn-delete et affiche une confirmation avant de soumettre le formulaire. */
$(function () {
    var deleteForm = null;

    $(document).on('click', '.btn-delete', function (e) {
        e.preventDefault();
        deleteForm = $(this).closest('form');
        var message = $(this).data('message') || 'Êtes-vous sûr de vouloir supprimer cet élément ?';
        $('#deleteModalMessage').text(message);
        $('#deleteModal').modal('show');
    });

    $('#deleteModalConfirm').on('click', function () {
        if (deleteForm) {
            deleteForm.submit();
        }
    });
});

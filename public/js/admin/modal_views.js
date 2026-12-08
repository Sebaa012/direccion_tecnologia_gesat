$(document).ready(function () {
    $(".container").hide().fadeIn(800);

    $(document).on('click', '#btn-actualizar', function () {
        $('#modal-actualizar').modal('show');
    });



    $(document).on('click', '#btn-eliminar', function () {
        $('#modal-eliminar').modal('show');
    });


});
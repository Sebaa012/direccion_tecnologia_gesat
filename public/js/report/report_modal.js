$(document).ready(function () {
  $(".container").hide().fadeIn(800);
  //console.log("Hola");
  $(document).on("click", "#btn-historial" , function () {
    $("#modal-historial").fadeToggle().modal();
  });

  $(document).on("click", ".id_close", function () {
    $("#modal-historial").fadeOut('1000');
    });

})

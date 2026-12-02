$(document).ready(function () {
  console.log("Hola");
  $(document).on("click", "#btn-historial" , function () {
    $("#modal-historial").modal("show");
  });
})

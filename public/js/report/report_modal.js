$(document).ready(function () {
  $(".container").hide().fadeIn(800);

  $(document).on("click", "#btn-historial", function () {
    bootstrap.Modal.getOrCreateInstance(document.getElementById("modal-historial")).show();
  });
});

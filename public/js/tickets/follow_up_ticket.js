$(document).ready(function () {
  //console.log("HOLAAAA");
  $(".asignaciones").hide();
  $(".ticket").on("click", function () {
    console.log("HOLA")
      $(this).nextAll(".asignaciones").fadeToggle();
  })
})

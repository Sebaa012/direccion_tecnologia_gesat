$(document).ready(function () {
  obtenerTickets();
  setInterval(function () {
      obtenerTickets();
  }, 30000);

  function obtenerTickets() {
      $.ajax({
          url: window.baseURL + "tickets/listar_user",
          method: "GET",
          dataType: "JSON",
          success: function (solicitudes) {
              let tableTickets = '';
              if (!solicitudes || solicitudes.length == 0) {
                  tableTickets = '<tr><td colspan="4" class="text-center">No hay tickets disponibles</td></tr>';
              } else {
                  solicitudes.forEach(function (solicitud) {
                      tableTickets += `
                          <tr>
                            <td>${solicitud.id_solicitud}</td>
                              <td>${solicitud.nombre_solicitante}</td>
                              <td>${solicitud.departamento}</td>
                              <td class="d-none d-md-table-cell">${solicitud.tipo_solicitud}</td>
                              <td>${solicitud.descripcion}</td>
                              <td>${solicitud.estado}</td>

                          </tr>
                      `;
                  });
              }
              $('#ticket-list').html(tableTickets);
          },
          error: function (xhr, status, error) {
              console.error("Error al obtener tickets: ", error);
              $('#ticket-list').html('<tr><td colspan="5" class="text-center">Error al cargar tickets</td></tr>');
          }
      });
  }
});

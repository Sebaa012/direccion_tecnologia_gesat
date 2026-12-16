$(function () {
    console.log('Módulo de Mis Tickets - AJAX');
    $(".container, #title").hide().fadeIn(1000);

    function csrfMeta() {
        return $('meta[name="X-CSRF-TOKEN"]');
    }

    function actualizarCsrf(hash) {
        if (!hash) {
            return;
        }

        if (typeof window.refreshCsrfToken === 'function') {
            window.refreshCsrfToken(hash);
        } else {
            csrfMeta().attr('content', hash);
        }
    }

    function escapeHtml(texto) {
        return $('<div>').text(texto ?? '').html();
    }

    function mostrarAlerta(mensaje, tipo) {
        let $container = $('#mytickets-alert-container');
        let $alert = $('#mytickets-alert');

        $alert
            .removeClass('alert-success alert-warning alert-danger')
            .addClass('alert-' + (tipo || 'success'))
            .text(mensaje);

        $container.removeClass('d-none');
    }

    $.ajaxSetup({
        beforeSend: function (xhr, opciones) {
            if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(opciones.type)) {
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfMeta().attr('content') || '');
            }
        }
    });

    obtenerMisTickets();
    setInterval(function () {
        obtenerMisTickets();
    }, 30000);

    function obtenerMisTickets() {
        $.ajax({
            url: window.baseURL + 'tickets/mytickets/listar',
            method: 'GET',
            dataType: 'JSON',
            success: function (solicitudes) {
                let tableTickets = '';
                if (!solicitudes || solicitudes.length === 0) {
                    tableTickets = '<tr><td colspan="7" class="text-center">No hay tickets a resolver</td></tr>';
                } else {
                    solicitudes.forEach(function (solicitud) {
                        tableTickets += `
                            <tr>
                                <td class="d-none d-md-table-cell">${escapeHtml(solicitud.id_solicitud)}</td>
                                <td>${escapeHtml(solicitud.nombre_solicitante)}</td>
                                <td>${escapeHtml(solicitud.departamento)}</td>
                                <td class="d-none d-md-table-cell">${escapeHtml(solicitud.piso)}</td>
                                <td class="d-none d-md-table-cell">${escapeHtml(solicitud.tipo_solicitud)}</td>
                                <td>${escapeHtml(solicitud.descripcion)}</td>
                                <td>
                                    <button type="button" class="btn btn-success btn-sm btn-resolve" data-id-solicitud="${escapeHtml(solicitud.id_solicitud)}" title="Resuelto">
                                        <i class="fas fa-user-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm btn-escalar" data-id-solicitud="${escapeHtml(solicitud.id_solicitud)}" title="No resuelto">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                }
                $('#ticket-list').html(tableTickets);
            },
            error: function (xhr, status, error) {
                console.error('Error al obtener mis tickets:', error);
                $('#ticket-list').html('<tr><td colspan="7" class="text-center">Error al cargar tickets</td></tr>');
            }
        });
    }

    function modalResolve() {
        return bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-resolve'));
    }

    function modalEscalate() {
        return bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-escalate'));
    }

    function mostrarError($errorEl, $textarea, mensaje) {
        $errorEl.removeClass('d-none').text(mensaje);
        if ($textarea) {
            $textarea.addClass('is-invalid');
        }
    }

    function limpiarError($errorEl, $textarea) {
        $errorEl.addClass('d-none').text('');
        if ($textarea) {
            $textarea.removeClass('is-invalid');
        }
    }

    $(document).on('click', '#ticket-list .btn-resolve', function () {
        let idSolicitud = $(this).data('id-solicitud');

        $('#form-resolve')[0].reset();
        limpiarError($('#resolve-error'), $('#descripcion_resolve'));
        $('#id_solicitud_resolve').val(idSolicitud);

        modalResolve().show();
    });

    $(document).on('click', '#ticket-list .btn-escalar', function () {
        let idSolicitud = $(this).data('id-solicitud');

        $('#form-escalate')[0].reset();
        limpiarError($('#escalate-error'), $('#descripcion_escalate'));
        $('#id_solicitud_escalate').val(idSolicitud);

        modalEscalate().show();
    });

    function enviarAccionTicket(config) {
        let $form = config.$form;
        let $boton = config.$boton;
        let $error = config.$error;
        let $textarea = config.$textarea;
        let idSolicitud = config.idSolicitud;
        let descripcion = ($textarea.val() || '').trim();

        if (!idSolicitud) {
            mostrarError($error, null, 'No se identificó el ticket. Cierre el modal e intente de nuevo.');
            return;
        }

        if (descripcion === '') {
            mostrarError($error, $textarea, 'La descripción no puede estar vacía.');
            return;
        }

        limpiarError($error, $textarea);
        $boton.prop('disabled', true);

        $.ajax({
            url: window.baseURL + config.endpoint + idSolicitud,
            method: 'POST',
            dataType: 'JSON',
            data: {
                descripcion: descripcion
            },
            success: function (response) {
                if (response.status !== 'success') {
                    actualizarCsrf(response.csrf_hash);
                    mostrarError($error, $textarea, response.message || config.errorDefault);
                    return;
                }

                config.modal().hide();
                $form[0].reset();
                actualizarCsrf(response.csrf_hash);
                mostrarAlerta(response.message || config.successDefault, config.alertType);
                obtenerMisTickets();
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    mostrarError($error, null, 'El token de seguridad expiró. Recargue la página e intente de nuevo.');
                    return;
                }

                mostrarError($error, null, config.errorDefault);
                console.error(config.logError, xhr.responseText || xhr.statusText);
            },
            complete: function () {
                $boton.prop('disabled', false);
            }
        });
    }

    // Enviar resolución (Resuelto) por AJAX
    $('#form-resolve').on('submit', function (event) {
        event.preventDefault();

        enviarAccionTicket({
            $form: $(this),
            $boton: $(this).find('.btn-confirmar-resolve'),
            $error: $('#resolve-error'),
            $textarea: $('#descripcion_resolve'),
            idSolicitud: $('#id_solicitud_resolve').val(),
            endpoint: 'tickets/resolve/',
            modal: modalResolve,
            alertType: 'success',
            successDefault: 'Solicitud resuelta correctamente',
            errorDefault: 'Ocurrió un error al resolver el ticket. Intente de nuevo.',
            logError: 'Error al resolver ticket:'
        });
    });

    // Enviar escalamiento (No resuelto) por AJAX
    $('#form-escalate').on('submit', function (event) {
        event.preventDefault();

        enviarAccionTicket({
            $form: $(this),
            $boton: $(this).find('.btn-confirmar-escalate'),
            $error: $('#escalate-error'),
            $textarea: $('#descripcion_escalate'),
            idSolicitud: $('#id_solicitud_escalate').val(),
            endpoint: 'tickets/escalar/',
            modal: modalEscalate,
            alertType: 'warning',
            successDefault: 'Ticket marcado como no resuelto correctamente',
            errorDefault: 'Ocurrió un error al marcar el ticket como no resuelto. Intente de nuevo.',
            logError: 'Error al escalar ticket:'
        });
    });
});

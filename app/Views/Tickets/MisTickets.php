<?php echo $this->extend('Layout/layout'); ?>
<?php echo $this->section('content') ?>


<?php if (session()->get('rol') == null ){ ?>
    <script>
        window.location.href = "/";
    </script>
<?php } ?>

<div class="mt-2">

    <div id="mytickets-alert-container" class="row justify-content-center d-none">
        <div class="col d-flex justify-content-center">
            <div id="mytickets-alert" class="alert alert-success w-50 text-center" role="alert"></div>
        </div>
    </div>

    <?php if (isset($_GET['resolved']) && $_GET['resolved'] == 1) { ?>
        <div class="row justify-content-center">
            <div class="col d-flex justify-content-center">
                <div class="alert alert-success w-50 text-center" role="alert">Solicitud resuelta correctamente</div>
            </div>
        </div>
    <?php } ?>

    <?php if (isset($_GET['escalated']) && $_GET['escalated'] == 1) { ?>
        <div class="row justify-content-center">
            <div class="col d-flex justify-content-center">
                <div class="alert alert-warning w-50 text-center" role="alert">Ticket marcado como no resuelto correctamente</div>
            </div>
        </div>
    <?php } ?>

    <div class="row justify-content-center" id="title">
        <div class="col">
            <h1 class="text-center fw-bold">Tickets Asignados</h1>
            <p class="text-center text-secondary fw-bold border-bottom">Elija el requerimiento a atender</p>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th class="d-none d-md-table-cell">ID</th>
                                <th>Solicitante</th>
                                <th>Departamento</th>
                                <th class="d-none d-md-table-cell">Piso</th>
                                <th class="d-none d-md-table-cell">Requerimiento</th>
                                <th>Detalle</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="ticket-list">
                            <!-- Se carga dinámicamente -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Resolver Ticket -->
    <div class="modal fade" id="modal-resolve">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-resolve" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_solicitud" id="id_solicitud_resolve" value="">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title fw-bold">Resolver Ticket</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-danger small mb-2 d-none" id="resolve-error"></p>
                        <label for="descripcion_resolve" class="form-label">Añada más detalles a su resolución:</label>
                        <textarea name="descripcion" id="descripcion_resolve" class="form-control descripcion" rows="4"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success btn-confirmar-resolve">Confirmar Resolución</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal No Resuelto / Escalar Ticket -->
    <div class="modal fade" id="modal-escalate">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-escalate" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_solicitud" id="id_solicitud_escalate" value="">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title fw-bold">Marcar como No Resuelto</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-danger small mb-2 d-none" id="escalate-error"></p>
                        <label for="descripcion_escalate" class="form-label">Añada el motivo por el cual no se resolvió:</label>
                        <textarea name="descripcion" id="descripcion_escalate" class="form-control descripcion" rows="4"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger btn-confirmar-escalate">Escalar incidente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php echo $this->endSection(); ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('js/tickets/my_tickets_ajax.js') ?>"></script>
<?= $this->endSection() ?>

<?= $this->extend('Layout/layout'); ?>
<?= $this->section('content'); ?>
<div class="row text-center mt-4">
    <div class="col-md-12">
        <a href="<?php echo base_url('/') ?>" class="btn btn-primary mb-3 bg-white text-primary border border-primary shadow" id="btn_return"><i class="fa-solid fa-arrow-left"></i>Volver a la página principal</a>
    </div>
</div>

<div class="container">
    <h1 class="mt-3 fw-bold text-primary text-center border-bottom mb-3">Tickets por Atender</h1>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th class="">ID</th>
                                <th>Solicitante</th>
                                <th>Departamento</th>
                                <th class="d-none d-md-table-cell">Requerimiento</th>
                                <th>Detalle</th>
                                <th>Estado</th>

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
</div>

<?php echo $this->endSection(); ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('js/tickets/user_view_ticket.js') ?>"></script>
<?= $this->endSection() ?>

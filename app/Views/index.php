<?php echo $this->extend('Layout/layout'); ?>

<?php echo $this->section('content') ?>

<?php if(session()->get('rol') == 'ADMINISTRADOR') { ?>
    <script>
        window.location.href = "/tickets/dashboard";
    </script>
<?php } else if((session()->get('rol') == 'TECNICO')) { ?>
    <script>
        window.location.href = "tickets/mytickets";
    </script>

<?php } ?>


    <div class="text-center bg-light border border-botton mb-5">
        <div class="container">
            <!-- <img src="img/logo.png" alt="" class="rounded" height="100px" width="100px">-->
            <div class="row py-3 align-items-center">
                <div class="col-12 col-md-3 text-center text-md-start mb-2 mb-md-0">
                    <img src="img/logo_alcaldia.png" alt="Logo Alcaldía" class="rounded" height="100" width="100">
                </div>
                <div class="col-12 col-md-6">
                    <h1 class="text-dark fw-bold mb-1">Bienvenido</h1>
                    <p class="fw-bold fs-5 mb-0">Sistema de Gestión de Soporte y Apoyo Técnico (GESAT).</p>
                </div>
                <div class="d-none d-md-block col-md-3"></div>
            </div>
        </div>
    </div>

    <!-- Fila con dos tarjetas centradas y separadas -->
    <div class="row justify-content-center g-4" id="group_cards">
        <!-- Tarjeta Izquierda -->
        <div class="col-12 col-md-4 col-lg-3">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="card-title text-primary fw-semibold mb-3"><i class="fa-solid fa-users-gear"></i> Iniciar Sesión</h4>
                        <p class="card-text text-muted mb-4">
                            Accede al sistema con tus credenciales asignadas.
                        </p>
                    </div>
                    <form action="<?php echo base_url('/login'); ?>" method="get">
                        <button type="submit" class="btn btn-primary w-100 py-2">Iniciar Sesión</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tarjeta Derecha -->
        <div class="col-12 col-md-4 col-lg-3">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="card-title text-secondary fw-semibold mb-3"><i class="fa-solid fa-bell"></i> Reportar Incidencia</h4>
                        <p class="card-text text-muted mb-4">
                            Registra una nueva solicitud o problema técnico.
                        </p>
                    </div>
                    <form action="<?php echo base_url('/solicitudes'); ?>" method="get">
                        <button type="submit" class="btn btn-secondary w-100 py-2">Reportar Incidencia</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 col-lg-3">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="card-title text-info fw-semibold mb-3"><i class="fa-solid fa-file-medical"></i> Visualizar Tickets</h4>
                        <p class="card-text text-muted mb-4">
                            Seguimiento del estado de su ticket.
                        </p>
                    </div>
                    <form action="<?php echo base_url('/solicitudes/tickets'); ?>" method="get">
                        <button type="submit" class="btn btn-info text-white w-100 py-2">Visualizar Tickets</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php echo $this->endSection(); ?>
<?= $this->section('scripts'); ?>
<script src="<?= base_url('js/main_view.js') ?>"></script>
<?= $this->endSection(); ?>

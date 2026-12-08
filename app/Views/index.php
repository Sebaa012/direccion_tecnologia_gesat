<?php echo $this->extend('Layout/layout'); ?>

<?php echo $this->section('content') ?>

<?php if(session()->get('rol') == 'ADMINISTRADOR') { ?>
    <script>
        window.location.href = "/dashboard";
    </script>
<?php } else if((session()->get('rol') == 'TECNICO')) { ?>
    <script>
        window.location.href = "tickets/mytickets";
    </script>

<?php } ?>


    <div class="text-center mb-5 bg-primary py-5 mb-5">
        <div class="container">
            <!-- <img src="img/logo.jpg" alt="" class="rounded" height="100px" width="100px">-->
            <h1 class="text-white fw-bold">Bienvenido</h1>
            <p class="fw-bold fs-5">Sistema de Gestión de Soporte y Apoyo Técnico (GESAT).</p>
        </div>
    </div>

    <!-- Fila con dos tarjetas centradas y separadas -->
    <div class="row justify-content-center g-4" id="group_cards">
        <!-- Tarjeta Izquierda -->
        <div class="col-12 col-md-5 col-lg-4">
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
        <div class="col-12 col-md-5 col-lg-4">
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
    </div>

<?php echo $this->endSection(); ?>
<?= $this->section('scripts'); ?>
<script src="<?= base_url('js/main_view.js') ?>"></script>
<?= $this->endSection(); ?>

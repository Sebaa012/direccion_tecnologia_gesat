<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand text-primary" href="#">GESAT</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">

                <?php if (session()->get('rol') == 'ADMINISTRADOR') { ?>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="" href="<?= base_url('/tickets/dashboard') ?>" id="elem1"><i class="fa-solid fa-ticket"></i> Tickets</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" aria-current="" href="<?= base_url('/tickets/pendientes') ?>" id="elem2"><i class="fa-solid fa-bell-concierge"></i> Pendientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="" href="<?= base_url('administration') ?>" id="elem3"><i class="fa-solid fa-users"></i> Administrar Usuarios</a>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/tickets/mytickets') ?>"><i class="fa-solid fa-exclamation" id="elem4"></i>Mis Tickets</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="" href="<?= base_url('reportes') ?>" id="elem2"><i class="fa-solid fa-newspaper"></i> Reportes</a>
                </li>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="" href="<?= base_url('/tickets/seguimiento') ?>" id="elem2"><i class="fa-solid fa-person-walking-dashed-line-arrow-right"></i>Seguimiento</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mt-3 py-2 my-sm-0">
                    <span class="navbar-text text-white mt-3 py-2 my-sm-0">
                        <?= session()->get('nombre_u') . ' ' . session()->get('apellido_u') ?>
                    </span>
                </li>
                <li class="nav-item">
                    <form id="logout-form" action="<?=base_url('/logout')?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger ms-3">Cerrar Sesión</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?= $this->section('scripts') ?>
<script src="<?= base_url('js/navbar.js') ?>"></script>
<?= $this->endSection(); ?>

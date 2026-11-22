<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">GESAT</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                
                <?php if (session()->get('rol') == 'ADMINISTRADOR') { ?>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?= base_url('/dashboard') ?>">Tickets</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/tickets/pendientes') ?>">Pendientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('reportes') ?>">Reportes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('administration') ?>">Administrar Usuarios</a>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/tickets/mytickets') ?>">Mis Tickets</a>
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
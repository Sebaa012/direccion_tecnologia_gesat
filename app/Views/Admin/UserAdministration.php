<?= $this->extend('Layout/layout') ?>

<?= $this->section('content') ?>

<?php if (session()->get('rol') == null || session('rol') != 'ADMINISTRADOR') { ?>
    <script>
        window.location.href = "/";
    </script>
<?php } ?>


<div class="container mt-3">
    <h1 class="title text-center border-bottom fw-bold">Administración de Usuarios</h1>
    <div class="row row-cols-1 row-cols-md-2 g-4 mt-2">
        <div class="col">
            <div class="card shadow-sm text-center h-100 w-100">
                <div class="card-title pt-3">
                    <h4 class="text-center fw-bold">Crear Usuario</h4>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="card-text text-muted text-left">Cree un usuario a partir de su cédula y determine su rol.</p>
                    <a href="<?= base_url('/administration/insert') ?>" class="btn btn-success w-75 mt-auto mx-auto">Crear Usuario <i class="fa-solid fa-user-plus"></i></a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm text-center h-100 w-100">
                <div class="card-title pt-3">
                    <h4 class="text-center fw-bold">Actualizar Usuario</h4>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="card-text text-muted text-left">Actualice los datos del usuario (Nombre, Apellido, Contraseña, Rol y Teléfono).</p>
                    <a href="#" class="btn btn-warning w-75 mt-auto mx-auto" id="btn-actualizar">Actualizar Usuario <i class="fa-solid fa-user-pen"></i></a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm text-center h-100 w-100">
                <div class="card-title pt-3">
                    <h4 class="text-center fw-bold">Eliminar Usuario</h4>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="card-text text-left text-danger">Eliminar un usuario puede implicar una pérdida en las solicitudes registradas</p>
                    <a href="#" class="btn btn-danger w-75 mt-auto mx-auto" id="btn-eliminar">Eliminar Usuario <i class="fa-solid fa-user-xmark"></i></a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm text-center h-100 w-100">
                <div class="card-title pt-3">
                    <h4 class="text-center fw-bold">Consultar Usuarios</h4>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="card-text text-muted text-left">Datos  de los usuarios (estadísticas e información personal).</p>
                    <a href="<?= base_url('/administration/consult') ?>" class="btn btn-primary w-75 mt-auto mx-auto">Consultar Usuario <i class="fa-solid fa-user-check"></i></a>
                </div>
            </div>
        </div>
    </div>


</div>

<div class="modal fade" id="modal-actualizar">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Actualizar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-check">
                    <?php foreach ($usuarios as $usuario): ?>
                        <label class="form-check-label d-flex justify-content-between align-items-center border p-2 rounded mb-2" for="id_usuario_<?= $usuario['id_usuario'] ?>">
                            <?= $usuario['nombre_u'] . " " . $usuario['apellido_u'] ?>
                            <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario'] ?>">
                            <a href="<?= base_url('/administration/updateUser/' . $usuario['id_usuario']) ?>" class="btn btn-warning"><i class="fa-solid fa-user-pen"></i></a>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-eliminar">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Eliminar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-check">
                    <?php foreach ($usuarios as $usuario): ?>
                        <form action="<?= base_url('administration/disableUser/' . $usuario['id_usuario']) ?>" method="post" class="d-flex justify-content-between align-items-center border p-2 rounded mb-2">
                        <?= csrf_field() ?>

                        <?= $usuario['nombre_u'] . " " . $usuario['apellido_u'] ?>
                            <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario'] ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro de eliminar este usuario?')"><i class="fa-solid fa-user-xmark"></i></button>
                        </form>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo $this->endSection(); ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/admin/modal_views.js') ?>"></script>
<?= $this->endSection() ?>

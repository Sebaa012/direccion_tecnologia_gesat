<?php echo $this->extend('Layout/layout'); ?>
<?php echo $this->section('content') ?>

<?php if (session()->get('rol') == null ){ ?>
    <script>
        window.location.href = "/";
    </script>
<?php } ?>

<script>
    alert("EN CONSTRUCCIÓN");
</script>
<div class="container">

<div class="row">
    <div class="col col-6">
        <h1 class="title fw-bold border-bottom text-center mt-3">Seguimiento de Tickets</h1>

        <div class="row d-flex justify-content-center mt-5">
        <div class="card shadow w-75">
            <div class="card-body">
                <div class="card-title">
                    <h3 class="border-bottom text-center fw-bold text-dark">Filtros de búsqueda</h3>
                </div>
                <div class=" row">
                    <form action="">
                    <div class="row mb-3 py-3 d-flex justify-content-center">
                        <select class="form-select form-select-lg w-50" name="" id="">
                            <option>TODOS</option>
                            <?php foreach ($departamentos as $departamento): ?>
                            <option value="<?=$departamento['departamento']?>"><?php echo $departamento['departamento']?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row mb-3 py-3 d-flex justify-content-center">
                        <select class="form-select form-select-lg w-50" name="" id="">
                            <option value="1">ENERO</option>
                            <option value="2">FEBRERO</option>
                            <option value="3">MARZO</option>
                            <option value="4">ABRIL</option>
                            <option value="5">MAYO</option>
                            <option value="6">JUNIO</option>
                            <option value="7">JULIO</option>
                            <option value="8">AGOSTO</option>
                            <option value="9">SEPTIEMBRE</option>
                            <option value="10">OCTUBRE</option>
                            <option value="11">NOVIEMBRE</option>
                            <option value="12">DICIEMBRE</option>
                        </select>
                    </div>
                    <div class="row mb-3 py-3 d-flex justify-content-center"><button class="btn btn-info fw-bold fs-4 w-50 text-center text-white">Búsqueda por ID</button></div>
                    <div class="row mx-5 mb-3 py-3 d-flex justify-content-center"><button class="btn btn-primary fw-bold w-25 text-center text-white">Buscar</button></div>

                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>

    <div class="col col-6">
        <h1 class="text-primary border-bottom text-center">Debug: Seguimiento de Tickets</h1>

        <?php foreach($ticket_asignacion as $ta): ?>
        <div class="row d-flex justify-content-center mb-3">
            <div class="card  rounded-4 card-sm card-shadow opacity-10 border-light border-opacity-10 bg-primary w-50">
                <div class="card-body mx-auto">
                    <div class="row d-flex-justify-content-center">
                        <h3 class="text-white text-center ticket" role="button">Ticket #<?=$ta['id_solicitud']?></h3>
                        <p class="card-text text-white"><?=esc(date('d-m-Y', strtotime($ta['fecha_soli'])))?> / <?=($ta['departamento'])?></p>
                        <?php foreach($ta['asignaciones'] as $asignaciones): ?>
                        <div class=" mx-3 my-3 ms-auto row py-3 border rounded-4 border-dark border-opacity-25 bg-white asignaciones text-dark">
                            <h5 class="text-center fw-bold">Asignación #<?=esc($asignaciones['id_asignacion'])?></h5>
                            <ul>
                                <li>Técnico encargado: <?=esc($asignaciones['tecnico'])?></li>
                                <li>Fecha de Asignación: <?=esc(date('H:i d-m-Y', strtotime($asignaciones['fecha_asig'])))?></li>
                                <?php if ($asignaciones['fecha_rea']): ?>
                                    <li>Fecha de reasignación: <?=esc($asignaciones['fecha_rea'])?></li>
                                <?php endif;?>
                            </ul>
                        </div>
                        <?php endforeach;?>
                    </div>
                </div>
            </div>
        </div>

        <?php endforeach;?>
    </div>
</div>
</div>
<?=$this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('js/tickets/follow_up_ticket.js') ?>"></script>
<?= $this->endSection() ?>

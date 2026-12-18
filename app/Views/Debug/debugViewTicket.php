<?= $this->extend('Layout/layout') ?>
<?= $this->section('content') ?>

<div class="container">

    <h1 class="text-primary border-bottom text-center">Debug: Seguimiento de Tickets</h1>

    <?php foreach($ticket_asignacion as $ta): ?>
    <div class="row d-flex justify-content-center mb-3">
        <div class="card  card-sm card-shadow opacity-100 border-light border-opacity-10 bg-secondary">
            <div class="card-body w-50 mx-auto">
                <div class="row d-flex-justify-content-center">
                    <h3 class=" bg-dark text-white text-center">Ticket #<?=$ta['id_solicitud']?></h3>
                    <p class="card-text"><?=date('d-m-Y', strtotime($ta['fecha_soli']))?> / <?=$ta['departamento']?></p>
                </div>
                </div>
                <?php foreach($ta['asignaciones'] as $asignaciones): ?>
                <div class="row py-3 border border-dark">
                    <h5 class="text-center fw-bold">Asignación #<?=$asignaciones['id_asignacion']?></h5>
                    <ul>
                        <li>Técnico encargado: <?=$asignaciones['tecnico']?></li>
                        <li>Fecha de reasignación: <?=$asignaciones['fecha_rea']?></li>
                    </ul>
                </div>
                <?php endforeach;?>
        </div>
    </div>

    <?php endforeach;?>
</div>
<?=$this->endSection() ?>

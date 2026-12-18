<?= $this->extend('Layout/layout') ?>
<?= $this->section('content') ?>

<?php if (session()->get('rol') != 'DESARROLLADOR' ){ ?>
    <script>
        window.location.href = "/";
    </script>
<?php } ?>

<div class="container">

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
<?=$this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('js/tickets/follow_up_ticket.js') ?>"></script>
<?= $this->endSection() ?>

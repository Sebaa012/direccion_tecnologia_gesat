<?php
 echo $this->extend('Layout/layout');
?>

<?php echo $this->section('content') ?>

<?php if (session()->get('rol') == null ){ ?>
    <script>
        window.location.href = "/";
    </script>
<?php } ?>



<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="text-center fw-bold">Reportes</h1>
            <p class="text-center text-secondary fw-bold border-bottom">Seleccione el tipo de reporte que desea generar</p>
        </div>

        <div class="col-md-8 mt-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="card-title text-center mb-4">Reportes de Solicitudes</h2>
                    <div class="d-grid gap-3">
                        <button class="btn btn-primary btn-lg" id="btn-historial">Reporte de Solicitudes</button>
                        <a href="<?= base_url('reportes/bitacora') ?>" class="btn btn-secondary btn-lg" target="_blank" rel="noopener noreferrer">Bitácora de Solicitudes</a>
                    </div>
                </div>
            </div>
</div>

<div class="modal fade" id="modal-historial">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form-historial" method="post" action="<?=base_url('/reportes/historial');?>" target="_blank">
                <?= csrf_field() ?>
                <input type="hidden" name="historial" id="historial" value="">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold text-white">Generar historial por mes</h5>
                    <button type="button" class="btn-close btn-close-white id_close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-danger small mb-2 d-none" id="escalate-error"></p>
                    <label for="mes_select" class="form-label"></label>
                    <select name="mes_select" id="mes_select" class="form-select" arial=".form-select-md">
                        <option value="1">Enero</option>
                        <option value="2">Febrero</option>
                        <option value="3">Marzo</option>
                        <option value="4">Abril</option>
                        <option value="5">Mayo</option>
                        <option value="6">Junio</option>
                        <option value="7">Julio</option>
                        <option value="8">Agosto</option>
                        <option value="9">Septiembre</option>
                        <option value="10">Octubre</option>
                        <option value="11">Noviembre</option>
                        <option value="12">Diciembre</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary id_close" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Listo</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>


<?php echo $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('js/report/report_modal.js') ?>"></script>
<?= $this->endSection() ?>

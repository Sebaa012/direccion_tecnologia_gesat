<?php echo $this->extend('Layout/layout'); ?>
<?php echo $this->section('content') ?>

<script>
    alert("EN CONSTRUCCIÓN");
</script>
<div class="container">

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

<?php echo $this->endSection(); ?>

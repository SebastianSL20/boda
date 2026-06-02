<?php

include("includes/verificar_sesion.php");
include("config/conexion.php");

$totalInvitados = mysqli_num_rows(
mysqli_query($conexion,"SELECT * FROM invitados")
);

$totalProveedores = mysqli_num_rows(
mysqli_query($conexion,"SELECT * FROM proveedores")
);

$totalTareas = mysqli_num_rows(
mysqli_query($conexion,"SELECT * FROM tareas")
);

$totalPendientes = mysqli_num_rows(
mysqli_query(
$conexion,
"SELECT * FROM tareas
WHERE estado='Pendiente'"
)
);

$consultaGasto = mysqli_query(
$conexion,
"SELECT SUM(importe) total
FROM gastos"
);

$gasto = mysqli_fetch_assoc($consultaGasto);

include("includes/header.php");
include("includes/menu.php");

?>

<div class="container mt-4">

<h2 class="mb-4">
Dashboard General
</h2>

<div class="row">

<div class="col-md-3">

<div class="card text-center shadow">

<div class="card-body">

<h5>Invitados</h5>

<h1>
<?php echo $totalInvitados; ?>
</h1>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow">

<div class="card-body">

<h5>Proveedores</h5>

<h1>
<?php echo $totalProveedores; ?>
</h1>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow">

<div class="card-body">

<h5>Tareas Pendientes</h5>

<h1>
<?php echo $totalPendientes; ?>
</h1>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow">

<div class="card-body">

<h5>Total Gastado</h5>

<h4>
$ <?php echo $gasto['total'] ?? 0; ?>
</h4>

</div>

</div>

</div>

</div>

<hr>

<div class="row mt-4">

<div class="col-md-6">

<div class="card">

<div class="card-header bg-primary text-white">

Resumen General

</div>

<div class="card-body">

<canvas id="graficoResumen"></canvas>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card">

<div class="card-header bg-success text-white">

Estado de Tareas

</div>

<div class="card-body">

<canvas id="graficoTareas"></canvas>

</div>

</div>

</div>

</div>

</div>

<script>

const resumen = document.getElementById('graficoResumen');

new Chart(resumen, {

type: 'bar',

data: {

labels: [
'Invitados',
'Proveedores',
'Tareas'
],

datasets: [{

label: 'Cantidad',

data: [
<?php echo $totalInvitados; ?>,
<?php echo $totalProveedores; ?>,
<?php echo $totalTareas; ?>
]

}]

}

});

const tareas = document.getElementById('graficoTareas');

new Chart(tareas, {

type: 'pie',

data: {

labels: [
'Pendientes',
'Otras'
],

datasets: [{

data: [
<?php echo $totalPendientes; ?>,
<?php echo ($totalTareas-$totalPendientes); ?>
]

}]

}

});

</script>

<?php include("includes/footer.php"); ?>
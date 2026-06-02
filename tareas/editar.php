<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

$id = $_GET["id"];

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];
    $fecha_inicio = $_POST["fecha_inicio"];
    $fecha_fin = $_POST["fecha_fin"];
    $estado = $_POST["estado"];

    mysqli_query(
        $conexion,
        "UPDATE tareas SET
        titulo='$titulo',
        descripcion='$descripcion',
        fecha_inicio='$fecha_inicio',
        fecha_fin='$fecha_fin',
        estado='$estado'
        WHERE id=$id"
    );

    header("Location:listar.php");
    exit();
}

$tarea = mysqli_fetch_assoc(
    mysqli_query(
        $conexion,
        "SELECT * FROM tareas WHERE id=$id"
    )
);

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-warning">

Editar Tarea

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Título</label>

<input
type="text"
name="titulo"
class="form-control"
value="<?php echo $tarea['titulo']; ?>"
required>

</div>

<div class="mb-3">

<label>Descripción</label>

<textarea
name="descripcion"
class="form-control"
rows="3"
required><?php echo $tarea['descripcion']; ?></textarea>

</div>

<div class="mb-3">

<label>Fecha Inicio</label>

<input
type="date"
name="fecha_inicio"
class="form-control"
value="<?php echo $tarea['fecha_inicio']; ?>"
required>

</div>

<div class="mb-3">

<label>Fecha Fin</label>

<input
type="date"
name="fecha_fin"
class="form-control"
value="<?php echo $tarea['fecha_fin']; ?>"
required>

</div>

<div class="mb-3">

<label>Estado</label>

<select
name="estado"
class="form-control">

<option <?php if($tarea['estado']=="Pendiente") echo "selected"; ?>>
Pendiente
</option>

<option <?php if($tarea['estado']=="En Proceso") echo "selected"; ?>>
En Proceso
</option>

<option <?php if($tarea['estado']=="Completada") echo "selected"; ?>>
Completada
</option>

</select>

</div>

<button class="btn btn-warning">
Actualizar
</button>

<a href="listar.php"
class="btn btn-secondary">
Volver
</a>

</form>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>
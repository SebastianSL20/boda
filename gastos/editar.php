<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

$id = $_GET["id"];

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $proveedor_id = $_POST["proveedor_id"];
    $fecha = $_POST["fecha"];
    $concepto = $_POST["concepto"];
    $importe = $_POST["importe"];

    mysqli_query(
        $conexion,
        "UPDATE gastos SET
        proveedor_id='$proveedor_id',
        fecha='$fecha',
        concepto='$concepto',
        importe='$importe'
        WHERE id=$id"
    );

    header("Location:listar.php");
    exit();
}

$gasto = mysqli_fetch_assoc(
    mysqli_query(
        $conexion,
        "SELECT * FROM gastos WHERE id=$id"
    )
);

$proveedores = mysqli_query(
    $conexion,
    "SELECT * FROM proveedores"
);

include("../includes/header.php");
include("../includes/menu.php");
?>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-warning">

Editar Gasto

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Proveedor</label>

<select name="proveedor_id"
        class="form-control">

<?php while($p=mysqli_fetch_assoc($proveedores)){ ?>

<option
value="<?php echo $p['id']; ?>"

<?php
if($gasto['proveedor_id']==$p['id']){
echo "selected";
}
?>

>

<?php echo $p['nombre']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Fecha</label>

<input
type="date"
name="fecha"
class="form-control"
value="<?php echo $gasto['fecha']; ?>"
required>

</div>

<div class="mb-3">

<label>Concepto</label>

<input
type="text"
name="concepto"
class="form-control"
value="<?php echo $gasto['concepto']; ?>"
required>

</div>

<div class="mb-3">

<label>Importe</label>

<input
type="number"
step="0.01"
name="importe"
class="form-control"
value="<?php echo $gasto['importe']; ?>"
required>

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
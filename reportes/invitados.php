<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

$resultado = mysqli_query(
$conexion,
"SELECT relacion,
COUNT(*) total
FROM invitados
GROUP BY relacion"
);

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

<h2>
Reporte de Invitados
</h2>

<table class="table table-bordered">

<tr>

<th>Relación</th>

<th>Total</th>

</tr>

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td>
<?php echo $fila['relacion']; ?>
</td>

<td>
<?php echo $fila['total']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

<?php include("../includes/footer.php"); ?>
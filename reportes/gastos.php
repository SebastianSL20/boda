<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

$sql = "

SELECT
p.nombre proveedor,
SUM(g.importe) total

FROM gastos g

INNER JOIN proveedores p
ON g.proveedor_id=p.id

GROUP BY p.nombre

";

$resultado = mysqli_query($conexion,$sql);

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

<h2>
Reporte de Gastos
</h2>

<table class="table table-bordered">

<tr>

<th>Proveedor</th>

<th>Total Gastado</th>

</tr>

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td>
<?php echo $fila['proveedor']; ?>
</td>

<td>
$ <?php echo $fila['total']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

<?php include("../includes/footer.php"); ?>
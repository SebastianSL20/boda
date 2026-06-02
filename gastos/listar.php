<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

$sql = "
SELECT
g.id,
g.fecha,
g.concepto,
g.importe,
p.nombre AS proveedor
FROM gastos g
INNER JOIN proveedores p
ON g.proveedor_id = p.id
ORDER BY g.id DESC
";

$resultado = mysqli_query($conexion,$sql);

include("../includes/header.php");
include("../includes/menu.php");
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">

        <h2>Lista de Gastos</h2>

        <a href="agregar.php"
           class="btn btn-success">

            Nuevo Gasto

        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Proveedor</th>
                <th>Fecha</th>
                <th>Concepto</th>
                <th>Importe</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

        <?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

            <tr>

                <td><?php echo $fila['id']; ?></td>

                <td><?php echo $fila['proveedor']; ?></td>

                <td><?php echo $fila['fecha']; ?></td>

                <td><?php echo $fila['concepto']; ?></td>

                <td>$ <?php echo $fila['importe']; ?></td>

                <td>

                    <a href="editar.php?id=<?php echo $fila['id']; ?>"
                       class="btn btn-warning btn-sm">

                        Editar

                    </a>

                    <a href="eliminar.php?id=<?php echo $fila['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirmarEliminar()">

                        Eliminar

                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

<?php include("../includes/footer.php"); ?>
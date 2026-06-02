<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

$resultado = mysqli_query(
    $conexion,
    "SELECT * FROM tareas ORDER BY fecha_fin ASC"
);

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">

        <h2>Lista de Tareas</h2>

        <a href="agregar.php"
           class="btn btn-success">

            Nueva Tarea

        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

        <?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

            <tr>

                <td><?php echo $fila['id']; ?></td>

                <td><?php echo $fila['titulo']; ?></td>

                <td><?php echo $fila['descripcion']; ?></td>

                <td><?php echo $fila['fecha_inicio']; ?></td>

                <td><?php echo $fila['fecha_fin']; ?></td>

                <td>

                    <?php

                    if($fila['estado']=="Pendiente"){
                        echo "<span class='badge bg-danger'>Pendiente</span>";
                    }
                    elseif($fila['estado']=="En Proceso"){
                        echo "<span class='badge bg-warning text-dark'>En Proceso</span>";
                    }
                    else{
                        echo "<span class='badge bg-success'>Completada</span>";
                    }

                    ?>

                </td>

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
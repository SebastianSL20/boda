<?php

session_start();

include("../config/conexion.php");

$resultado = mysqli_query(
    $conexion,
    "SELECT * FROM invitados ORDER BY id DESC"
);

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">

        <h2>Lista de Invitados</h2>

        <a href="agregar.php"
            class="btn btn-success">

            Nuevo Invitado

        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Relación</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            <?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

            <tr>

                <td><?php echo $fila['id']; ?></td>

                <td><?php echo $fila['nombre']; ?></td>

                <td><?php echo $fila['correo']; ?></td>

                <td><?php echo $fila['telefono']; ?></td>

                <td><?php echo $fila['relacion']; ?></td>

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
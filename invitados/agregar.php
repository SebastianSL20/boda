<?php

session_start();

include("../config/conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre=$_POST["nombre"];
    $correo=$_POST["correo"];
    $telefono=$_POST["telefono"];
    $relacion=$_POST["relacion"];

    mysqli_query(
        $conexion,
        "INSERT INTO invitados
        (nombre,correo,telefono,relacion)
        VALUES
        ('$nombre','$correo','$telefono','$relacion')"
    );

    header("Location:listar.php");
    exit();
}

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

    <div class="card">

        <div class="card-header bg-success text-white">
            Nuevo Invitado
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label>Nombre</label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Correo</label>

                    <input
                        type="email"
                        name="correo"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Teléfono</label>

                    <input
                        type="text"
                        name="telefono"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Relación</label>

                    <select
                        name="relacion"
                        class="form-control">

                        <option>Familia</option>
                        <option>Amigo</option>
                        <option>Trabajo</option>
                        <option>Otro</option>

                    </select>

                </div>

                <button
                    class="btn btn-success">

                    Guardar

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
<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];
    $fecha_inicio = $_POST["fecha_inicio"];
    $fecha_fin = $_POST["fecha_fin"];
    $estado = $_POST["estado"];

    mysqli_query(
        $conexion,
        "INSERT INTO tareas
        (titulo,descripcion,fecha_inicio,fecha_fin,estado)
        VALUES
        ('$titulo','$descripcion','$fecha_inicio','$fecha_fin','$estado')"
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

            Nueva Tarea

        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label>Título</label>

                    <input
                        type="text"
                        name="titulo"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Descripción</label>

                    <textarea
                        name="descripcion"
                        class="form-control"
                        rows="3"
                        required></textarea>

                </div>

                <div class="mb-3">

                    <label>Fecha Inicio</label>

                    <input
                        type="date"
                        name="fecha_inicio"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Fecha Fin</label>

                    <input
                        type="date"
                        name="fecha_fin"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Estado</label>

                    <select
                        name="estado"
                        class="form-control">

                        <option>Pendiente</option>
                        <option>En Proceso</option>
                        <option>Completada</option>

                    </select>

                </div>

                <button class="btn btn-success">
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
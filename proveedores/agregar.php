<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $telefono = $_POST["telefono"];
    $tipo = $_POST["tipo"];

    mysqli_query(
        $conexion,
        "INSERT INTO proveedores
        (nombre,correo,telefono,tipo)
        VALUES
        ('$nombre','$correo','$telefono','$tipo')"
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
            Registrar Proveedor
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Correo</label>
                    <input type="email"
                           name="correo"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Teléfono</label>
                    <input type="text"
                           name="telefono"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">

                    <label>Tipo de Proveedor</label>

                    <select name="tipo"
                            class="form-control">

                        <option>Catering</option>
                        <option>Fotografía</option>
                        <option>Decoración</option>
                        <option>Música</option>
                        <option>Transporte</option>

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
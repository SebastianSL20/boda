<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

$id = $_GET["id"];

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $telefono = $_POST["telefono"];
    $tipo = $_POST["tipo"];

    mysqli_query(
        $conexion,
        "UPDATE proveedores SET
        nombre='$nombre',
        correo='$correo',
        telefono='$telefono',
        tipo='$tipo'
        WHERE id=$id"
    );

    header("Location:listar.php");
    exit();
}

$consulta = mysqli_query(
    $conexion,
    "SELECT * FROM proveedores
     WHERE id=$id"
);

$proveedor = mysqli_fetch_assoc($consulta);

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

    <div class="card">

        <div class="card-header bg-warning">
            Editar Proveedor
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label>Nombre</label>

                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="<?php echo $proveedor['nombre']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label>Correo</label>

                    <input type="email"
                           name="correo"
                           class="form-control"
                           value="<?php echo $proveedor['correo']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label>Teléfono</label>

                    <input type="text"
                           name="telefono"
                           class="form-control"
                           value="<?php echo $proveedor['telefono']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label>Tipo</label>

                    <input type="text"
                           name="tipo"
                           class="form-control"
                           value="<?php echo $proveedor['tipo']; ?>"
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
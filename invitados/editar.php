<?php

session_start();

include("../config/conexion.php");

$id=$_GET["id"];

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre=$_POST["nombre"];
    $correo=$_POST["correo"];
    $telefono=$_POST["telefono"];
    $relacion=$_POST["relacion"];

    mysqli_query(
        $conexion,
        "UPDATE invitados SET
        nombre='$nombre',
        correo='$correo',
        telefono='$telefono',
        relacion='$relacion'
        WHERE id=$id"
    );

    header("Location:listar.php");
    exit();
}

$consulta=mysqli_query(
    $conexion,
    "SELECT * FROM invitados WHERE id=$id"
);

$invitado=mysqli_fetch_assoc($consulta);

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

    <div class="card">

        <div class="card-header bg-warning">
            Editar Invitado
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label>Nombre</label>

                    <input
                        type="text"
                        name="nombre"
                        value="<?php echo $invitado['nombre']; ?>"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Correo</label>

                    <input
                        type="email"
                        name="correo"
                        value="<?php echo $invitado['correo']; ?>"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Teléfono</label>

                    <input
                        type="text"
                        name="telefono"
                        value="<?php echo $invitado['telefono']; ?>"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Relación</label>

                    <input
                        type="text"
                        name="relacion"
                        value="<?php echo $invitado['relacion']; ?>"
                        class="form-control"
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
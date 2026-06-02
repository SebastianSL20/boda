<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $proveedor_id = $_POST["proveedor_id"];
    $fecha = $_POST["fecha"];
    $concepto = $_POST["concepto"];
    $importe = $_POST["importe"];

    mysqli_query(
        $conexion,
        "INSERT INTO gastos
        (proveedor_id,fecha,concepto,importe)
        VALUES
        ('$proveedor_id','$fecha','$concepto','$importe')"
    );

    header("Location:listar.php");
    exit();
}

$proveedores = mysqli_query(
    $conexion,
    "SELECT * FROM proveedores"
);

include("../includes/header.php");
include("../includes/menu.php");

?>

<div class="container mt-4">

    <div class="card">

        <div class="card-header bg-success text-white">
            Registrar Gasto
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label>Proveedor</label>

                    <select
                        name="proveedor_id"
                        class="form-control"
                        required>

                        <option value="">
                            Seleccione
                        </option>

                        <?php while($p=mysqli_fetch_assoc($proveedores)){ ?>

                            <option value="<?php echo $p['id']; ?>">

                                <?php echo $p['nombre']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Fecha</label>

                    <input
                        type="date"
                        name="fecha"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Concepto</label>

                    <input
                        type="text"
                        name="concepto"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Importe</label>

                    <input
                        type="number"
                        step="0.01"
                        name="importe"
                        class="form-control"
                        required>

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
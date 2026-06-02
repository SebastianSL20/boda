<?php
include("config/conexion.php");
include("includes/header.php");
?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            Conexión al Sistema
        </div>

        <div class="card-body">

            <?php
            if($conexion){
                echo "<h3 class='text-success'>Conexión exitosa a MySQL</h3>";
            }else{
                echo "<h3 class='text-danger'>Error de conexión</h3>";
            }
            ?>

        </div>

    </div>

</div>

<?php
include("includes/footer.php");
?>
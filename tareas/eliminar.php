<?php

include("../includes/verificar_sesion.php");
include("../config/conexion.php");

$id = $_GET["id"];

mysqli_query(
    $conexion,
    "DELETE FROM tareas
    WHERE id=$id"
);

header("Location:listar.php");
exit();

?>
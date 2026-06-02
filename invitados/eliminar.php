<?php

session_start();

include("../config/conexion.php");

$id=$_GET["id"];

mysqli_query(
    $conexion,
    "DELETE FROM invitados WHERE id=$id"
);

header("Location:listar.php");
exit();

?>
<?php

$host = "sqlXXX.infinityfree.com";
$usuario = "if0_12345678";
$password = "SistemaBoda1";
$bd = "if0_12345678_boda";

$conexion = mysqli_connect($host,$usuario,$password,$bd);

if(!$conexion){
    die("Error de conexión: " . mysqli_connect_error());
}

?>
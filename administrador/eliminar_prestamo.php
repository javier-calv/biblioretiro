<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso denegado.";
    exit;
}

$id= $_GET['id'];

$sql= "DELETE FROM prestamos WHERE id LIKE $id";

$rta= mysqli_query($conn, $sql);

if(!$rta){
    echo "No se ah eliminado";
}else{
    header("location:mostrar_prestamos.php");
}
?>
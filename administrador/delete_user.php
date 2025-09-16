<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso denegado.";
    exit;
}
include '../funciones/conex.php';

$id= $_GET['id'];

$sql= "DELETE FROM usuarios WHERE id LIKE $id";

$rta= mysqli_query($conn, $sql);

if(!$rta){
    echo "No se ah eliminado";
}else{
    header("location:eliminar_usuario.php");
}
?>
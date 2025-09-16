<?php
include "conex.php";

$hoy = date("Y-m-d");
$en_dos_dias = date("Y-m-d", strtotime("+2 days"));


$consulta= "SELECT prestamos.correo_usuario, libros.titulo AS titulo_libro, prestamos.fecha_devolucion
FROM prestamos
JOIN libros ON prestamos.id_libro = libros.id
WHERE prestamos.fecha_devolucion BETWEEN '$hoy' AND '$en_dos_dias' ";

$resultado = mysqli_query($conn, $consulta);

while ($fila= mysqli_fetch_assoc($resultado)){
    $para = $fila['correo_usuario'];
    $titulo=  $fila['titulo_libro'];
    $fecha = $fila['fecha_devolucio*n'];

    $asunto = "Recordatorio: libro \"$titulo\" vence pronto";
    $mensaje = "Hola,\n\nTe recordamos que el libro \"$titulo\" debe ser devuelto antes del $fecha.\n\nGracias.";
    $cabeceras = "From: juanmariacespedesprueba@gmail.com";

    mail($para, $asunto, $mensaje, $cabeceras);

}
?>
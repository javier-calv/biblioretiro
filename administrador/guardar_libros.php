<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso denegado.";
    exit;
}

$titulo= $_POST['titulo'] ?? '';
$autor= $_POST['autor']?? '';
$genero= $_POST['genero'] ?? '';
$disponibilidad = $_POST['disponibilidad'] ?? '1';
$cantidad= $_POST['cantidad'] ?? '';
$isbn = $_POST['isbn'] ?? '';


//se asegura que ningun campo este vacio
if ($isbn && $cantidad && $titulo && $autor && $genero && ($disponibilidad== "0" || $disponibilidad== "1")){
    $titulo = $conn->real_escape_string($titulo);
    $autor = $conn-> real_escape_string($autor);
    $genero = $conn-> real_escape_string($genero);
    $disponibilidad = (int)$disponibilidad;
    $cantidad = (int)$cantidad;
    $isbn= $_POST['isbn'];

    //envia los datos a la base de datos
    $consulta= "INSERT INTO libros (titulo, autor, genero, disponibilidad, isbn, cantidad_disponible)
    VALUES ('$titulo', '$autor', '$genero', $disponibilidad, '$isbn', '$cantidad')";

    //si la consulta sale bien se mostrara el mensaje "✅ Libro guardado correctamente."
    if ($conn->query($consulta) === TRUE) {
        echo "✅ Libro guardado correctamente.";
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
        </head>
        <body>
            <a href="guardar_libros.html">atras</a>
        </body>
        </html>
        <?php
    } else {
        echo "❌ Error al guardar el libro: " . $conn->error;
    }

} else {
    echo "⚠️ Todos los campos son obligatorios.";
}

$conn->close();
?>
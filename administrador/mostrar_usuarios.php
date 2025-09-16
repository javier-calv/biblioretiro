<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso denegado.";
    exit;
}


$consulta = " SELECT * FROM usuarios";
$resultado = $conn -> query($consulta);

if ($resultado-> num_rows >0 ){
?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
    </body>
    </html>
<?php
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>nombre</th>
            <th>email</th>
            <th>contraseña</th>
            <th>fecha registro</th>
            <th>rol</th>
            <th>Opciones</th>
        </tr>";

        while ($fila = $resultado->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . $fila['id'] . "</td>";
            echo "<td>" . htmlspecialchars($fila['nombre']) . "</td>";
            echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
            echo "<td>" . htmlspecialchars($fila['contraseña']) . "</td>";
            echo "<td>" . htmlspecialchars($fila['fecha_registro']) . "</td>";
            echo "<td>" . htmlspecialchars($fila['rol']). "</td>";
            echo "<td><a href='editar_usuario.php?id=". $fila['id']. "'>editar</a>"."</td>";
            echo "</tr>";

        }
        echo "</table>";
} else{
    echo "no hay usuarios guardados";

}
echo '<a href="panel_administrador.php">panel principal</a>';

?>

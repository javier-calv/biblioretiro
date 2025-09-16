<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Préstamos</title>
</head>
<body>

<form method="POST">
    <input type="text" name="buscar" placeholder="Buscar...">
    <input type="submit" value="Buscar">
</form>

<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso denegado.";
    exit;
}
if (!empty($_POST['buscar'])) {
    include '../funciones/conex.php';
    $buscar = $_POST['buscar'];
    $sql = "SELECT * FROM prestamos 
            WHERE id_libro LIKE '%$buscar%' 
            OR id_usuario LIKE '%$buscar%' 
            OR correo_usuario LIKE '%$buscar%' 
            OR id LIKE '%$buscar%'
            ORDER BY id DESC";
    
    $rta = mysqli_query($conn, $sql);

    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>ID Libro</th>
            <th>ID Usuario</th>
            <th>Correo</th>
            <th>Fecha Préstamo</th>
            <th>Fecha Devolución</th>
            <th>Reservar</th>
          </tr>";

    while ($fila = mysqli_fetch_assoc($rta)) {
        echo "<tr>
                <td>{$fila['id']}</td>
                <td>{$fila['id_libro']}</td>
                <td>{$fila['id_usuario']}</td>
                <td>{$fila['correo_usuario']}</td>
                <td>{$fila['fecha_prestamo']}</td>
                <td>{$fila['fecha_devolucion']}</td>
                <td><a href='reservas.php?id={$fila['id']}'>Reservar</a></td>
              </tr>";
    }

    echo "</table>";
}
?>

</body>
</html>


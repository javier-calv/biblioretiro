<?php
session_start();
include '../funciones/conex.php';

// Verifica que esté logueado y sea estudiante
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'estudiante') {
    header("Location: /xampp/htdocs/biblioretiro/login.php");
    exit();
}

$estudiante_id = $_SESSION['id'];

// Consulta para obtener los préstamos del estudiante
$sql = "SELECT prestamos.id, libros.titulo, prestamos.fecha_prestamo, prestamos.fecha_devolucion
        FROM prestamos
        INNER JOIN libros ON prestamos.id_libro = libros.id
        WHERE prestamos.id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $estudiante_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Préstamos</title>
</head>
<body>
    <h2>Mis Préstamos</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Título del Libro</th>
            <th>Fecha de Préstamo</th>
            <th>Fecha de Devolución</th>
        </tr>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($fila['titulo']); ?></td>
                <td><?php echo htmlspecialchars($fila['fecha_prestamo']); ?></td>
                <td><?php echo htmlspecialchars($fila['fecha_devolucion']); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="panel_estudiante.php">Volver al panel</a></p>
</body>
</html>

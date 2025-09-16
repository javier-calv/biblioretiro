<?php
session_start();
include '../funciones/conex.php';

// Obtener datos del formulario
$usuario_id = $_POST['usuario_id'] ?? null;
$libro_id = $_POST['libro_id'] ?? null;
$fecha_devolucion = $_POST['fechas_devolucion'] ?? null;

// Validar que los datos estén completos
if (!$usuario_id || !$libro_id || !$fecha_devolucion) {
    echo "❌ Datos incompletos.";
    exit;
}

// Verificar que el usuario no tenga más de 2 préstamos activos
$sql = $conn->prepare("SELECT COUNT(*) AS total FROM prestamos WHERE id_usuario = ?");
$sql->bind_param("i", $usuario_id);
$sql->execute();
$total = $sql->get_result()->fetch_assoc()['total'];

if ($total >= 2) {
    echo "⚠️ El usuario ya tiene 2 o más préstamos activos.";
    echo "<a href='buscar_libros.php' class='btn btn-primary mt-3'>Volver a buscar libros</a>";
    exit;
}

// Verificar disponibilidad del libro
$sql = $conn->prepare("SELECT cantidad_disponible FROM libros WHERE id = ?");
$sql->bind_param("i", $libro_id);
$sql->execute();
$cantidad = $sql->get_result()->fetch_assoc()['cantidad_disponible'] ?? 0;

if ($cantidad < 1) {
    echo "⚠️ No hay libros disponibles.";
    exit;
}

// Obtener el email del usuario seleccionado
$sql = $conn->prepare("SELECT email FROM usuarios WHERE id = ?");
$sql->bind_param("i", $usuario_id);
$sql->execute();
$result = $sql->get_result();
$correo_usuario = $result->fetch_assoc()['email'] ?? null;

if (!$correo_usuario) {
    echo "❌ Usuario no encontrado.";
    exit;
}

// Registrar préstamo
$sql = $conn->prepare("INSERT INTO prestamos (id_usuario, id_libro, fecha_devolucion, correo_usuario) VALUES (?, ?, ?, ?)");
$sql->bind_param("iiss", $usuario_id, $libro_id, $fecha_devolucion, $correo_usuario);

if ($sql->execute()) {
    // Actualizar cantidad y disponibilidad
    $conn->query("UPDATE libros SET cantidad_disponible = cantidad_disponible - 1 WHERE id = $libro_id");
    $conn->query("UPDATE libros SET disponibilidad = 0 WHERE id = $libro_id AND cantidad_disponible = 0");

    echo "✅ Préstamo registrado correctamente.<br>";
    echo "<a href='buscar_libros.php' class='btn btn-primary mt-3'>Volver a buscar libros</a>";
} else {
    echo "❌ Error al registrar el préstamo.";
}

$conn->close();
?>

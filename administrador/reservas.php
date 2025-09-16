<?php
session_start();
include '../funciones/conex.php';

// Obtener datos del formulario
$usuario_id = $_POST['usuario_id'] ?? null;
$libro_id = $_POST['libro_id'] ?? null;
$fecha_devolucion = $_POST['fechas_devolucion'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado de la reserva</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #e0e0e0;
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      background-color: #1e1e1e;
      border: none;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.6);
      max-width: 500px;
      width: 100%;
    }
    .btn-primary {
      background-color: #00bcd4;
      border: none;
      font-weight: 600;
    }
    .btn-primary:hover {
      background-color: #0097a7;
    }
  </style>
</head>
<body>

<div class="card text-center">
<?php
// Validar que los datos estén completos
if (!$usuario_id || !$libro_id || !$fecha_devolucion) {
    echo "<div class='alert alert-danger'><i class='bi bi-exclamation-octagon'></i> Datos incompletos.</div>";
    echo "<a href='buscar_libros.php' class='btn btn-primary mt-3'><i class='bi bi-arrow-left'></i> Volver</a>";
    exit;
}

// Verificar que el usuario no tenga más de 2 préstamos activos
$sql = $conn->prepare("SELECT COUNT(*) AS total FROM prestamos WHERE id_usuario = ?");
$sql->bind_param("i", $usuario_id);
$sql->execute();
$total = $sql->get_result()->fetch_assoc()['total'];

if ($total >= 2) {
    echo "<div class='alert alert-warning'><i class='bi bi-exclamation-triangle'></i> El usuario ya tiene 2 o más préstamos activos.</div>";
    echo "<a href='buscar_libros.php' class='btn btn-primary mt-3'><i class='bi bi-arrow-left'></i> Volver a buscar libros</a>";
    exit;
}

// Verificar disponibilidad del libro
$sql = $conn->prepare("SELECT cantidad_disponible FROM libros WHERE id = ?");
$sql->bind_param("i", $libro_id);
$sql->execute();
$cantidad = $sql->get_result()->fetch_assoc()['cantidad_disponible'] ?? 0;

if ($cantidad < 1) {
    echo "<div class='alert alert-warning'><i class='bi bi-journal-x'></i> No hay ejemplares disponibles de este libro.</div>";
    echo "<a href='buscar_libros.php' class='btn btn-primary mt-3'><i class='bi bi-arrow-left'></i> Volver</a>";
    exit;
}

// Obtener el email del usuario seleccionado
$sql = $conn->prepare("SELECT email FROM usuarios WHERE id = ?");
$sql->bind_param("i", $usuario_id);
$sql->execute();
$result = $sql->get_result();
$correo_usuario = $result->fetch_assoc()['email'] ?? null;

if (!$correo_usuario) {
    echo "<div class='alert alert-danger'><i class='bi bi-person-x'></i> Usuario no encontrado.</div>";
    echo "<a href='buscar_libros.php' class='btn btn-primary mt-3'><i class='bi bi-arrow-left'></i> Volver</a>";
    exit;
}

// Registrar préstamo
$sql = $conn->prepare("INSERT INTO prestamos (id_usuario, id_libro, fecha_devolucion, correo_usuario) VALUES (?, ?, ?, ?)");
$sql->bind_param("iiss", $usuario_id, $libro_id, $fecha_devolucion, $correo_usuario);

if ($sql->execute()) {
    // Actualizar cantidad y disponibilidad
    $conn->query("UPDATE libros SET cantidad_disponible = cantidad_disponible - 1 WHERE id = $libro_id");
    $conn->query("UPDATE libros SET disponibilidad = 0 WHERE id = $libro_id AND cantidad_disponible = 0");

    echo "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Préstamo registrado correctamente.</div>";
    echo "<p class='text-muted'>El libro debe devolverse antes de: <strong>" . htmlspecialchars($fecha_devolucion) . "</strong></p>";
    echo "<a href='buscar_libros.php' class='btn btn-primary mt-3'><i class='bi bi-search'></i> Volver a buscar libros</a>";
} else {
    echo "<div class='alert alert-danger'><i class='bi bi-x-circle'></i> Error al registrar el préstamo.</div>";
    echo "<a href='buscar_libros.php' class='btn btn-primary mt-3'><i class='bi bi-arrow-left'></i> Volver</a>";
}

$conn->close();
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


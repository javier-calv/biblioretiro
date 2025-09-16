<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso denegado.";
    exit;
}

if (!isset($_GET['id'])) {
    exit("ID no proporcionado.");
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];
    $fecha = $_POST['fecha_registro'];
    $rol = $_POST['rol'];

    $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, email=?, contraseña=?, fecha_registro=?, rol=? WHERE id=?");
    $stmt->bind_param("sssssi", $nombre, $email, $contraseña, $fecha, $rol, $id);

    if ($stmt->execute()) {
        echo "Usuario actualizado, voler al inicio. <a href='panel_administrador.php'>Volver</a>";
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    exit;
}

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($usuario = $resultado->fetch_assoc()):
?>
<h2>Editar Usuario</h2>
<form method="post">
    Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required><br><br>
    Contraseña: <input type="text" name="contraseña" value="<?= htmlspecialchars($usuario['contraseña']) ?>" required><br><br>
    Fecha de registro: <input type="date" name="fecha_registro" value="<?= htmlspecialchars($usuario['fecha_registro']) ?>" required><br><br>
    Rol: <input type="text" name="rol" value="<?= htmlspecialchars($usuario['rol']) ?>" required><br><br>
    <input type="submit" value="Guardar cambios">
</form>
<?php
else:
    echo "Usuario no encontrado.";
endif;

$stmt->close();
?>

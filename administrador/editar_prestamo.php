<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "<div class='alert alert-danger text-center mt-5'>Acceso denegado.</div>";
    exit;
}

// Obtener préstamo específico
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $resultado = $conn->query("SELECT * FROM prestamos WHERE id = $id");
    $fila = $resultado->fetch_assoc();
}

// Obtener todos los usuarios
$usuarios = $conn->query("SELECT id, nombre, email FROM usuarios ORDER BY nombre ASC");

// Obtener todos los libros
$libros = $conn->query("SELECT id, titulo FROM libros ORDER BY titulo ASC");

// Guardar cambios y redirigir
if (isset($_POST['guardar'])) {
    $id = $_POST['id'];
    $id_usuario = $_POST['id_usuario'];
    $id_libro = $_POST['id_libro'];
    $correo = $_POST['correo_usuario'];
    $prestamo = $_POST['fecha_prestamo'];
    $devolucion = $_POST['fecha_devolucion'];

    $conn->query("UPDATE prestamos SET 
        id_usuario = '$id_usuario',
        id_libro = '$id_libro',
        correo_usuario = '$correo',
        fecha_prestamo = '$prestamo',
        fecha_devolucion = '$devolucion'
        WHERE id = $id");

    header("Location: mostrar_prestamos.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Préstamo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background-color: #0d1117;
    color: #e6edf3;
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.form-container {
    background-color: #161b22;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,0,0,0.7);
    width: 100%;
    max-width: 500px;
}

h2 {
    text-align: center;
    color: #58a6ff;
    margin-bottom: 20px;
}

.input-group-text {
    background-color: #21262d;
    border: 1px solid #30363d;
    color: #e6edf3;
}

select, input[type="text"], input[type="date"] {
    background-color: #21262d;
    border: 1px solid #30363d;
    color: #e6edf3;
}

input[type="submit"] {
    width: 100%;
    padding: 12px;
    background-color: #f1c40f;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    color: #000;
    cursor: pointer;
    transition:0.3s;
}

input[type="submit"]:hover {
    background-color: #f39c12;
}
</style>
</head>
<body>

<div class="form-container">
    <h2><i class="bi bi-pencil-square"></i> Editar Préstamo</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $fila['id'] ?>">

        <label>Usuario:</label>
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <select name="id_usuario" class="form-select" required>
                <?php while($u = $usuarios->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>" <?= $u['id']==$fila['id_usuario']?'selected':'' ?>>
                        <?= htmlspecialchars($u['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <label>Libro:</label>
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-journal-bookmark"></i></span>
            <select name="id_libro" class="form-select" required>
                <?php while($l = $libros->fetch_assoc()): ?>
                    <option value="<?= $l['id'] ?>" <?= $l['id']==$fila['id_libro']?'selected':'' ?>>
                        <?= htmlspecialchars($l['titulo']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <label>Correo:</label>
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="text" name="correo_usuario" class="form-control" value="<?= $fila['correo_usuario'] ?>" required>
        </div>

        <label>Fecha Préstamo:</label>
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-calendar-check"></i></span>
            <input type="date" name="fecha_prestamo" class="form-control" value="<?= $fila['fecha_prestamo'] ?>" required>
        </div>

        <label>Fecha Devolución:</label>
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-calendar-x"></i></span>
            <input type="date" name="fecha_devolucion" class="form-control" value="<?= $fila['fecha_devolucion'] ?>" required>
        </div>

        <input type="submit" name="guardar" value="Guardar cambios">
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

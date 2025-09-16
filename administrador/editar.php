<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    exit("<div class='alert alert-danger text-center mt-5'>Acceso denegado.</div>");
}

if (!isset($_GET['id'])) {
    exit("ID no proporcionado.");
}

$id = intval($_GET['id']);

// Guardar cambios
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $genero = $_POST['genero'];
    $disponible = isset($_POST['disponibilidad']) ? 1 : 0;
    $isbn = $_POST['isbn'];

    $sql = "UPDATE libros 
            SET titulo='$titulo', autor='$autor', genero='$genero', 
                disponibilidad=$disponible, isbn='$isbn' 
            WHERE id=$id";

    if($conn->query($sql)) {
        header("Location: mostrar_libros.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// Obtener datos del libro
$stmt = $conn->prepare("SELECT * FROM libros WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$libro = $resultado->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Libro</title>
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

select, input[type="text"] {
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

.form-check-input {
    background-color: #21262d;
    border-color: #30363d;
}
</style>
</head>
<body>

<div class="form-container">
    <h2><i class="bi bi-journal-text"></i> Editar Libro</h2>
    <form method="POST">
        <div class="mb-3">
            <label><i class="bi bi-journal-text"></i> Título:</label>
            <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
        </div>

        <div class="mb-3">
            <label><i class="bi bi-person"></i> Autor:</label>
            <input type="text" name="autor" class="form-control" value="<?= htmlspecialchars($libro['autor']) ?>" required>
        </div>

        <div class="mb-3">
            <label><i class="bi bi-tags"></i> Género:</label>
            <input type="text" name="genero" class="form-control" value="<?= htmlspecialchars($libro['genero']) ?>" required>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="disponibilidad" id="disponibilidad" <?= $libro['disponibilidad'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="disponibilidad"><i class="bi bi-check-circle"></i> Disponible</label>
        </div>

        <div class="mb-3">
            <label><i class="bi bi-upc-scan"></i> ISBN:</label>
            <input type="text" name="isbn" class="form-control" value="<?= htmlspecialchars($libro['isbn']) ?>" required>
        </div>

        <input type="submit" value="Guardar cambios">
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

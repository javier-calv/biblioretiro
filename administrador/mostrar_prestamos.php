<?php
include '../funciones/conex.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "<div class='alert alert-danger text-center mt-5'>Acceso denegado.</div>";
    exit;
}

// Consulta con JOIN para mostrar nombre del usuario y título del libro
$consulta = "SELECT prestamos.id, prestamos.id_usuario, prestamos.id_libro, prestamos.correo_usuario, 
                    prestamos.fecha_prestamo, prestamos.fecha_devolucion,
                    usuarios.nombre AS nombre_usuario,
                    libros.titulo AS titulo_libro
             FROM prestamos
             LEFT JOIN usuarios ON prestamos.id_usuario = usuarios.id
             LEFT JOIN libros ON prestamos.id_libro = libros.id
             ORDER BY prestamos.id DESC";
$resultado = $conn->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestión de Préstamos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background-color: #0d1117;
    color: #e6edf3;
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
}

/* Título */
h1 {
    text-align: center;
    margin: 30px 0;
    color: #58a6ff;
    font-weight: 600;
}

/* Contenedor de la tabla */
.table-container {
    max-width: 1200px;
    margin: auto;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(0,0,0,0.7);
    background-color: #161b22;
    padding: 20px;
}

/* Tabla */
.table, .table th, .table td {
    background-color: #161b22 !important;
    color: #e6edf3 !important;
    border: 1px solid #30363d !important;
}
.table thead th {
    background-color: #21262d !important;
    color: #58a6ff !important;
}
.table tbody tr:hover td {
    background-color: #1c2128 !important;
}

/* Botones */
.btn-edit {
    background-color: #f1c40f;
    border: none;
    color: #000;
}
.btn-edit:hover { background-color: #f39c12; }
.btn-delete {
    background-color: #e74c3c;
    border: none;
    color: #fff;
}
.btn-delete:hover { background-color: #c0392b; }
.back-btn {
    background-color: #444c56;
    color: #e6edf3;
    border: none;
}
.back-btn:hover { background-color: #586069; }

/* Centrado general */
.text-center { text-align: center; }
</style>
</head>
<body>

<h1><i class="bi bi-journal-check"></i> Gestión de Préstamos</h1>

<div class="table-container">
    <?php if ($resultado->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table align-middle text-center mb-0">
            <thead>
                <tr>
                    <th><i class="bi bi-hash"></i> ID</th>
                    <th><i class="bi bi-person"></i> Usuario</th>
                    <th><i class="bi bi-book"></i> Libro</th>
                    <th><i class="bi bi-envelope"></i> Correo</th>
                    <th><i class="bi bi-calendar2-plus"></i> Fecha Préstamo</th>
                    <th><i class="bi bi-calendar2-check"></i> Fecha Devolución</th>
                    <th class="text-center"><i class="bi bi-pencil"></i></th>
                    <th class="text-center"><i class="bi bi-x-circle"></i></th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila['id'] ?></td>
                    <td><?= htmlspecialchars($fila['nombre_usuario'] ?? $fila['id_usuario']) ?></td>
                    <td><?= htmlspecialchars($fila['titulo_libro'] ?? $fila['id_libro']) ?></td>
                    <td><?= htmlspecialchars($fila['correo_usuario']) ?></td>
                    <td><?= htmlspecialchars($fila['fecha_prestamo']) ?></td>
                    <td><?= htmlspecialchars($fila['fecha_devolucion']) ?></td>
                    <td class="text-center">
                        <a href="editar_prestamo.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-edit" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                    <td class="text-center">
                        <a href="eliminar_prestamo.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-delete"
                           onclick="return confirm('¿Seguro que deseas eliminar este préstamo?');" title="Eliminar">
                           <i class="bi bi-trash3"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="alert alert-warning text-center">No hay préstamos registrados.</div>
    <?php endif; ?>
</div>

<div class="text-center mt-4">
    <a href="panel_administrador.php" class="btn back-btn">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

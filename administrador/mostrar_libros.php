<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso denegado.";
    exit;
}

$consulta = "SELECT * FROM libros";
$resultado = $conn->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listado de Libros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #0d1117; /* Fondo general */
      color: #e6edf3;
      font-family: 'Poppins', sans-serif;
    }
    h1 {
      text-align: center;
      margin: 30px 0;
      color: #58a6ff;
      font-weight: 600;
    }
    /* 🔥 Override fuerte para quitar blanco */
    .table, 
    .table th, 
    .table td {
      background-color: #161b22 !important;
      color: #e6edf3 !important;
      border: 1px solid #30363d !important;
    }
    .table thead th {
      background-color: #21262d !important;
      color: #f0f6fc !important;
    }
    .table tbody tr:hover td {
      background-color: #1c2128 !important;
    }
    .badge-disponible {
      background-color: #2ea043;
    }
    .badge-no {
      background-color: #f85149;
    }
    .btn-edit {
      background-color: #f1c40f;
      border: none;
      color: #000;
    }
    .btn-edit:hover {
      background-color: #f39c12;
    }
    .btn-delete {
      background-color: #e74c3c;
      border: none;
      color: #fff;
    }
    .btn-delete:hover {
      background-color: #c0392b;
    }
    .back-btn {
      background-color: #444c56;
      color: #e6edf3;
      border: none;
    }
    .back-btn:hover {
      background-color: #586069;
    }
    .table-container {
      max-width: 1100px;
      margin: auto;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 12px rgba(0,0,0,0.6);
    }
  </style>
</head>
<body>

  <h1><i class="bi bi-collection"></i> Catálogo de Libros</h1>

  <div class="table-container">
    <?php if ($resultado->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th><i class="bi bi-hash"></i> ID</th>
              <th><i class="bi bi-journal-text"></i> Título</th>
              <th><i class="bi bi-person"></i> Autor</th>
              <th><i class="bi bi-tags"></i> Género</th>
              <th><i class="bi bi-check-circle"></i> Estado</th>
              <th><i class="bi bi-upc-scan"></i> ISBN</th>
              <th><i class="bi bi-box"></i> Cantidad</th>
              <th class="text-center"><i class="bi bi-pencil"></i></th>
              <th class="text-center"><i class="bi bi-x-circle"></i></th>
            </tr>
          </thead>
          <tbody>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
              <tr>
                <td><?= $fila['id'] ?></td>
                <td><?= htmlspecialchars($fila['titulo']) ?></td>
                <td><?= htmlspecialchars($fila['autor']) ?></td>
                <td><?= htmlspecialchars($fila['genero']) ?></td>
                <td>
                  <span class="badge <?= $fila['disponibilidad'] ? 'badge-disponible' : 'badge-no' ?>">
                    <?= $fila['disponibilidad'] ? "Disponible" : "No disponible" ?>
                  </span>
                </td>
                <td><?= htmlspecialchars($fila['isbn']) ?></td>
                <td><?= htmlspecialchars($fila['cantidad_disponible']) ?></td>
                <td class="text-center">
                  <a href="editar.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-edit" title="Editar">
                    <i class="bi bi-pencil"></i>
                  </a>
                </td>
                <td class="text-center">
                  <a href="eliminar_libro.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-delete"
                     onclick="return confirm('¿Seguro que deseas eliminar este libro?');" title="Eliminar">
                    <i class="bi bi-trash3"></i>
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-warning text-center">No hay libros guardados.</div>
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

<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "<div class='alert alert-danger text-center'>Acceso denegado.</div>";
    exit;
}

$consulta = "SELECT * FROM usuarios";
$resultado = $conn->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Usuarios Registrados</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #e0e0e0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    h2 {
      color: #00bcd4;
      font-weight: bold;
      margin-bottom: 30px;
    }
    .card {
      background-color: #1e1e1e;
      border: none;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.4);
      transition: transform 0.2s;
    }
    .card:hover {
      transform: translateY(-3px);
    }
    .card-title {
      font-size: 1.1rem;
      font-weight: 600;
      color: #ffffff;
    }
    .info {
      font-size: 0.9rem;
      color: #b0b0b0;
    }
    .btn-danger {
      background-color: #e63946;
      border: none;
      border-radius: 8px;
    }
    .btn-danger:hover {
      background-color: #ff4d5a;
    }
    .btn-secondary {
      border-radius: 8px;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <h2 class="text-center"><i class="bi bi-people-fill"></i> Usuarios Registrados</h2>

  <?php if ($resultado->num_rows > 0): ?>
    <div class="row">
      <?php while ($fila = $resultado->fetch_assoc()): ?>
        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($fila['nombre']) ?></h5>
              <p class="info"><i class="bi bi-envelope"></i> <?= htmlspecialchars($fila['email']) ?></p>
              <p class="info"><i class="bi bi-lock-fill"></i> <?= htmlspecialchars($fila['contraseña']) ?></p>
              <p class="info"><i class="bi bi-calendar-date"></i> <?= htmlspecialchars($fila['fecha_registro']) ?></p>
              <p class="info"><i class="bi bi-person-badge-fill"></i> Rol: <?= htmlspecialchars($fila['rol']) ?></p>
              <div class="d-flex justify-content-end mt-3">
                <a href="delete_user.php?id=<?= $fila['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('¿Seguro que quieres eliminar este usuario?');">
                  <i class="bi bi-trash"></i> Eliminar
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-warning text-center">No hay usuarios guardados.</div>
  <?php endif; ?>

  <div class="mt-4 text-center">
    <a href="panel_administrador.php" class="btn btn-secondary">
      <i class="bi bi-house-door"></i> Volver al Panel
    </a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

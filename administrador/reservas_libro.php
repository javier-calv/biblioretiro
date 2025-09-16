<?php
session_start();
include '../funciones/conex.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "<div class='alert alert-danger text-center'>Acceso denegado.</div>";
    exit;
}

// Obtener todos los usuarios
$usuarios = $conn->query("SELECT id, nombre, email FROM usuarios");

// Obtener libros disponibles
$libros = $conn->query("SELECT id, titulo FROM libros WHERE disponibilidad = 1");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservar libro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #e0e0e0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      background-color: #1e1e1e;
      border: none;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.5);
    }
    h2 {
      color: #00bcd4;
      font-weight: bold;
    }
    label {
      color: #b0b0b0;
      font-weight: 500;
    }
    .form-select, .form-control {
      background-color: #2a2a2a;
      border: 1px solid #444;
      color: #e0e0e0;
    }
    .form-select option {
      background: #2a2a2a;
      color: #e0e0e0;
    }
    .btn-primary {
      background-color: #00bcd4;
      border: none;
      font-weight: 600;
    }
    .btn-primary:hover {
      background-color: #0097a7;
    }
    .btn-secondary {
      border-radius: 8px;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="card mx-auto" style="max-width: 600px;">
    <h2 class="text-center mb-4"><i class="bi bi-bookmark-plus"></i> Reservar Libro</h2>

    <form action="reservas.php" method="POST" class="needs-validation" novalidate>
      
      <!-- Selector de Usuario -->
      <div class="mb-3">
        <label for="usuario_id" class="form-label"><i class="bi bi-person-fill"></i> Seleccione el usuario:</label>
        <select name="usuario_id" class="form-select" required>
          <option value="" disabled selected>-- Seleccione un usuario --</option>
          <?php while($u = $usuarios->fetch_assoc()): ?>
            <option value="<?= $u['id'] ?>">
              <?= htmlspecialchars($u['nombre']) ?> (<?= htmlspecialchars($u['email']) ?>)
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <!-- Selector de Libro -->
      <div class="mb-3">
        <label for="libro_id" class="form-label"><i class="bi bi-journal-bookmark"></i> Seleccione un libro:</label>
        <select name="libro_id" class="form-select" required>
          <option value="" disabled selected>-- Seleccione un libro --</option>
          <?php while($l = $libros->fetch_assoc()): ?>
            <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['titulo']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <!-- Fecha de devolución -->
      <div class="mb-3">
        <label for="fechas_devolucion" class="form-label"><i class="bi bi-calendar-date"></i> Fecha de devolución:</label>
        <input type="date" name="fechas_devolucion" class="form-control"
               min="<?= date('Y-m-d') ?>" 
               max="<?= date('Y-m-d', strtotime('+1 year')) ?>" 
               required>
      </div>

      <!-- Botones -->
      <div class="d-flex justify-content-between">
        <a href="panel_administrador.php" class="btn btn-outline-secondary">
          <i class="bi bi-house-door"></i> Volver
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-circle"></i> Validar préstamo
        </button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


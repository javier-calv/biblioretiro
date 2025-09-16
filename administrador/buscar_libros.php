<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "<div class='alert alert-danger text-center'>Acceso denegado.</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Buscar Libros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #0d1117; /* fondo general oscuro */
      color: #e6edf3;
      font-family: 'Poppins', sans-serif;
    }
    h2 {
      color: #58a6ff;
      font-weight: 600;
    }
    .table, .table th, .table td {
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
    .btn-success {
      background-color: #2ea043;
      border: none;
    }
    .btn-success:hover {
      background-color: #238636;
    }
    .btn-secondary {
      background-color: #6e7681;
      border: none;
      color: #fff;
    }
    .btn-secondary:disabled {
      opacity: 0.6;
    }
    .btn-outline-secondary {
      border-color: #58a6ff;
      color: #58a6ff;
    }
    .btn-outline-secondary:hover {
      background-color: #58a6ff;
      color: #0d1117;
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

<div class="container mt-5">
  <h2 class="mb-4 text-center"><i class="bi bi-search"></i> Buscar libros</h2>

  <!-- Formulario de búsqueda -->
  <form method="POST" class="row g-3 mb-4">
    <div class="col-md-9">
      <input type="text" name="buscar" class="form-control" placeholder="Buscar por título, autor, género, etc." required>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-primary w-100" title="Buscar">
        <i class="bi bi-search"></i>
      </button>
    </div>
  </form>

  <div class="mb-3">
    <a href="panel_administrador.php" class="btn btn-outline-secondary">
      <i class="bi bi-house-door-fill"></i> Panel principal
    </a>
  </div>

<?php
if (!empty($_POST['buscar'])) {
    include '../funciones/conex.php';
    $buscar = mysqli_real_escape_string($conn, $_POST['buscar']);

    $sql = "SELECT * FROM libros 
            WHERE titulo LIKE '%$buscar%' 
            OR autor LIKE '%$buscar%' 
            OR genero LIKE '%$buscar%' 
            OR id LIKE '%$buscar%' 
            ORDER BY id DESC";
    $rta = mysqli_query($conn, $sql);

    if (mysqli_num_rows($rta) > 0) {
        echo '<div class="table-container">';
        echo '<div class="table-responsive">';
        echo '<table class="table align-middle">';
        echo '<thead>
                <tr>
                  <th>ID</th>
                  <th>Título</th>
                  <th>Autor</th>
                  <th>Género</th>
                  <th>Disponible</th>
                  <th class="text-center">Reservar</th>
                </tr>
              </thead><tbody>';

        while ($fila = mysqli_fetch_assoc($rta)) {
            $disponible = $fila['disponibilidad'];
            echo "<tr>
                    <td>{$fila['id']}</td>
                    <td>" . htmlspecialchars($fila['titulo']) . "</td>
                    <td>" . htmlspecialchars($fila['autor']) . "</td>
                    <td>" . htmlspecialchars($fila['genero']) . "</td>
                    <td>" . ($disponible ? 'Sí' : 'No') . "</td>
                    <td class='text-center'>";

            if ($disponible) {
                echo "<form method='POST' action='reservas_libro.php' class='d-inline'>
                        <input type='hidden' name='usuario_id' value='{$_SESSION['id']}'>
                        <input type='hidden' name='libro_id' value='{$fila['id']}'>
                        <input type='hidden' name='fechas_devolucion' value='" . date('Y-m-d', strtotime('+7 days')) . "'>
                        <button type='submit' class='btn btn-success' title='Reservar'>
                          <i class='bi bi-bookmark-plus'></i>
                        </button>
                      </form>";
            } else {
                echo "<button class='btn btn-secondary' title='No disponible' disabled>
                        <i class='bi bi-bookmark-dash'></i>
                      </button>";
            }

            echo "</td></tr>";
        }

        echo '</tbody></table></div></div>';
    } else {
        echo '<div class="alert alert-warning text-center">No se encontraron resultados para tu búsqueda.</div>';
    }
}
?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


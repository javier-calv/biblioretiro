<?php
include '../funciones/conex.php';
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso denegado.";
    exit;
}

$consulta = "SELECT * FROM usuarios";
$resultado = $conn->query($consulta);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios Registrados</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d1117;
            color: #c9d1d9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .navbar {
            background-color: #161b22;
        }
        h2 {
            color: #e6edf3;
        }
        .user-card {
            background-color: #161b22;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            transition: background 0.2s, transform 0.2s;
        }
        .user-card:hover {
            background-color: #1c2128;
            transform: translateY(-3px);
        }
        .user-header h5 {
            color: #e6edf3;
            font-weight: 600;
        }
        .user-info p {
            margin: 4px 0;
            font-size: 0.9rem;
        }
        .user-info strong {
            color: #e6edf3;
        }
        .badge {
            font-size: 0.75rem;
            padding: 6px 10px;
            border-radius: 8px;
        }
        .actions {
            margin-top: 12px;
        }
        .btn-action {
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-edit {
            background: #238636;
            color: #fff;
        }
        .btn-edit:hover {
            background: #2ea043;
        }
        .btn-delete {
            background: #da3633;
            color: #fff;
        }
        .btn-delete:hover {
            background: #f85149;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="panel_administrador.php">📚 BiblioRetiro - Admin</a>
    <div class="d-flex">
        <span class="navbar-text text-light me-3">
            <?= htmlspecialchars($_SESSION['correo']) ?>
        </span>
        <a href="../funciones/logout.php" class="btn btn-sm btn-outline-light">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container my-5">
    <h2 class="mb-4 text-center">Usuarios Registrados</h2>

    <?php if ($resultado->num_rows > 0) { ?>
        <div class="row">
            <?php while ($fila = $resultado->fetch_assoc()) { 
                $rol = htmlspecialchars($fila['rol']);
                $borderColor = ($rol === 'administrador') ? '#f85149' : (($rol === 'profesor') ? '#58a6ff' : '#2ea043');
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="user-card" style="border-left: 4px solid <?= $borderColor ?>;">
                        <div class="user-header d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0"><?= htmlspecialchars($fila['nombre']) ?></h5>
                            <span class="badge" style="background: <?= $borderColor ?>;"><?= $rol ?></span>
                        </div>
                        <div class="user-info">
                            <p><i class="bi bi-person-badge"></i> <strong>ID:</strong> <?= $fila['id'] ?></p>
                            <p><i class="bi bi-envelope"></i> <strong>Email:</strong> <?= htmlspecialchars($fila['email']) ?></p>
                            <p><i class="bi bi-calendar"></i> <strong>Registro:</strong> <?= htmlspecialchars($fila['fecha_registro']) ?></p>
                        </div>
                        <div class="actions">
                            <a href="editar_usuario.php?id=<?= $fila['id'] ?>" class="btn-action btn-edit">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <a href="eliminar_usuario.php?id=<?= $fila['id'] ?>" class="btn-action btn-delete">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="alert alert-warning text-center">No hay usuarios guardados</div>
    <?php } ?>

    <div class="text-center mt-4">
        <a href="panel_administrador.php" class="btn btn-outline-light">⬅ Volver al panel</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

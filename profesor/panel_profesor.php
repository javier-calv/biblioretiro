<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'profesor') {
    echo "Acceso denegado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Profesor</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d1117;
            color: #e6edf3;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background-color: #161b22;
        }
        .card {
            background-color: #1c2128;
            border: 1px solid #2d333b;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 4px 12px rgba(0,0,0,0.6);
        }
        .card-title {
            font-size: 1.1rem;
            margin-bottom: 1rem;
            color: #ffffff;
            font-weight: 600;
        }
        .list-group-item {
            background-color: transparent;
            border: none;
            padding: 0.6rem 0;
        }
        .list-group-item a {
            color: #8b949e;
            text-decoration: none;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s;
        }
        .list-group-item a:hover {
            color: #58a6ff;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">BiblioRetiro - Profesor</a>
    <div class="d-flex">
        <span class="navbar-text text-light me-3">
            <?= htmlspecialchars($_SESSION['correo']) ?>
        </span>
        <a href="/xampp/htdocs/biblioretiro/funciones/logout.php" class="btn btn-sm btn-outline-light">Cerrar sesión</a>
    </div>
  </div>
</nav>

<!-- Header -->
<div class="container text-center my-5">
    <h2 class="fw-bold">Panel de Profesor</h2>
    <p class="text-secondary">Solicita prestamos y mira los libros disponiles.</p>
</div>

<!-- Secciones -->
<div class="container">
    <div class="row g-4">

        <!-- Libros -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-3">
                <h5 class="card-title"><i class="bi bi-book"></i> Libros</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="mostrar_libros.php"><i class="bi bi-journal-text"></i> Ver todos los libros</a></li>
                    <li class="list-group-item"><a href="buscar_libros.php"><i class="bi bi-search"></i> Buscar libros</a></li>
                    <li class="list-group-item"><a href="reservas_libro.php"><i class="bi bi-plus-circle"></i> Solicitar prestamo</a></li>
                </ul>
            </div>
        </div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php
$current_page = 'inicio';
$page_title = 'AcademiaApp - Dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>AcademiaApp
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Inicio</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-dark mb-3">Panel de Soluciones Académicas</h1>
        <p class="text-muted lead mx-auto" style="max-width: 700px;">
            Seleccione una de las herramientas desarrolladas bajo los principios de Programación Orientada a Objetos y patrones de diseño modernos.
        </p>
    </div>

    <div class="row g-4">
        <!-- Card 1: Calculadora IMC -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="card-icon-wrapper">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <h5 class="card-title">Calculadora de IMC</h5>
                    <p class="card-text">
                        Determine su Índice de Masa Corporal y categoría de salud utilizando parámetros biométricos estandarizados.
                    </p>
                    <a href="paginas/imc.php" class="btn btn-outline-primary mt-auto">Acceder</a>
                </div>
            </div>
        </div>

        <!-- Card 2: Conversor de Monedas -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="card-icon-wrapper">
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                    <h5 class="card-title">Conversor de Divisas</h5>
                    <p class="card-text">
                        Convierta montos entre diversas monedas globales con tasas de cambio y validaciones precisas.
                    </p>
                    <a href="paginas/moneda.php" class="btn btn-outline-primary mt-auto">Acceder</a>
                </div>
            </div>
        </div>

        <!-- Card 3: Generador de Contraseñas -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="card-icon-wrapper">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5 class="card-title">Generador de Contraseñas</h5>
                    <p class="card-text">
                        Cree contraseñas altamente seguras parametrizando longitud y tipos de caracteres permitidos.
                    </p>
                    <a href="paginas/password.php" class="btn btn-outline-primary mt-auto">Acceder</a>
                </div>
            </div>
        </div>

        <!-- Card 4: Calculadora de Promedio -->
        <div class="col-md-6 col-lg-4 mt-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="card-icon-wrapper">
                        <i class="bi bi-calculator"></i>
                    </div>
                    <h5 class="card-title">Calculadora de Promedio</h5>
                    <p class="card-text">
                        Procese calificaciones académicas para obtener promedios ponderados y estados de aprobación.
                    </p>
                    <a href="paginas/promedio.php" class="btn btn-outline-primary mt-auto">Acceder</a>
                </div>
            </div>
        </div>

        <!-- Card 5: Analizador de Texto -->
        <div class="col-md-6 col-lg-4 mt-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="card-icon-wrapper">
                        <i class="bi bi-file-text"></i>
                    </div>
                    <h5 class="card-title">Analizador de Texto</h5>
                    <p class="card-text">
                        Extraiga métricas detalladas de cadenas de texto: conteo de palabras, vocales, consonantes y longitud.
                    </p>
                    <a href="paginas/texto.php" class="btn btn-outline-primary mt-auto">Acceder</a>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="mt-auto bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">&copy; <?= date('Y') ?> AcademiaApp - Desarrollado bajo Arquitectura POO MVC-like</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

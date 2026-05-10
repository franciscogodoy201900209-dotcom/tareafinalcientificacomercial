<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Aplicación Académica' ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>AcademiaApp
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="target" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'inicio') ? 'active' : '' ?>" href="../index.php">Inicio</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= ($current_page != 'inicio') ? 'active' : '' ?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Soluciones
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item <?= ($current_page == 'imc') ? 'active' : '' ?>" href="imc.php"><i class="bi bi-heart-pulse me-2 text-primary"></i>Calculadora IMC</a></li>
                        <li><a class="dropdown-item <?= ($current_page == 'moneda') ? 'active' : '' ?>" href="moneda.php"><i class="bi bi-currency-exchange me-2 text-primary"></i>Conversor de Divisas</a></li>
                        <li><a class="dropdown-item <?= ($current_page == 'password') ? 'active' : '' ?>" href="password.php"><i class="bi bi-shield-lock me-2 text-primary"></i>Generador Contraseñas</a></li>
                        <li><a class="dropdown-item <?= ($current_page == 'promedio') ? 'active' : '' ?>" href="promedio.php"><i class="bi bi-calculator me-2 text-primary"></i>Calculadora Promedio</a></li>
                        <li><a class="dropdown-item <?= ($current_page == 'texto') ? 'active' : '' ?>" href="texto.php"><i class="bi bi-file-text me-2 text-primary"></i>Analizador de Texto</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">

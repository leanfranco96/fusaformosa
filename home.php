<?php
require_once __DIR__ . '/config.php';
$usuarioact = verificarSesion(false);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Gestión FUSAFOR</title>
    <link rel="stylesheet" href="estilos/estilos.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand mx-auto" href="home.php">
                <img src="img/pelota.png" alt="Logo" height="30">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="home.php">FU.SA.F<img src="img/pelota.png" alt="Logo" width="18">R</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="equipos-link">Equipos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="jugadores-link">Jugadores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="partidos-link">Partidos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="estadisticas-link">Estadísticas</a>
                    </li>
                </ul>
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item">
                        <span class="navbar-text me-3 text-light">Usuario: <?php echo e($usuarioact); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php" id="cerrarsesion">Cerrar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Área de trabajo central -->
    <div class="container mt-4" id="workspace">
        <div class="text-center">
            <p style="color: aliceblue; font-style: italic; font-size: 80px;">Sistema de Gestión FU.SA.F<img
                    src="img/pelota.png" alt="Logo" width="80">R</p>
            <p style="color: aliceblue; font-size: 30px;">FUSAFOR es una asociación que organiza torneos de futsal en la
                provincia de Formosa, donde participan dos
                categorías. La función principal es llevar un control estadístico de cada partido, club, jugadores, como
                así también el cobro de aranceles, cumplimientos de las reglamentaciones y elevar dicha información a
                las partes pertinentes.</p>
        </div>

        <h1 style="text-align: center; color:#ffffff">Tecnicatura Universitaria en Análisis y Diseño de Software</h1>
        <h1 style="text-align: center; color:#ffffff">Escuela de Formación Profesional U.N.a.F</h1>
        <div class="container overflow-hidden text-center">
            <div class="row gy-5">
                <div class="col-md-6">
                    <div class="p-3">
                        <h2 style="text-align: left; color:#ffffff">GRUPO</h2>
                        <ul style="text-align: left; color:#ffffff">
                            <li>Del Valle, Micaela Mariel</li>
                            <li>Franco, Leandro Ramon</li>
                            <li>Galeano, Fausto Emmanuel</li>
                            <li>Escobedo, Cristian Eduardo</li>
                            <li>Medina, Aldana Belén</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3">
                        <h2 style="text-align: left; color:#ffffff">Profesor</h2>
                        <ul style="text-align: left; color:#ffffff">
                            <li>Riveros, Gabriel E.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="scripts/homejs.js"></script>
</body>

</html>

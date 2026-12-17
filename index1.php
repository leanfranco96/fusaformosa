<?php
$mostrarModalRegistro = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registro']));
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulario de Inicio de Sesión</title>
    <link rel="stylesheet" href="estilos/estiloind1.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="scripts/scriptind1.js"></script>
</head>

<body>
    <h1>Iniciar Sesión FU.SA.F<img src="img/pelota.png" alt="Logo" width="30">R</h1>

    <div class="cajacontenedora">
        <form id="login-form">
            <div class="form-group">
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="login-actions">
                <input type="submit" value="Iniciar Sesión" class="btn btn-primary">
                <button type="button" class="btn btn-primary" id="openModalBtn">Registrarse</button>
            </div>
        </form>
        <div id="message"></div>
    </div>

    <div class="grupito">
        <h2>Grupo 11</h2>
        <ul>
            <li>Del Valle Mariel</li>
            <li>Escobedo Cristian</li>
            <li>Franco Leandro</li>
            <li>Galeano Fausto Emmanuel</li>
            <li>Medina Aldana</li>
        </ul>
    </div>

    <!-- Modal de Registro -->
    <div id="registroModal" class="modal"<?php echo $mostrarModalRegistro ? ' style="display: block;"' : ''; ?>>
        <div class="modal-content">
            <span class="close" id="closeModalBtn">&times;</span>
            <form method="post">
                <label for="reg-name">Ingrese un nombre de usuario</label>
                <input type="text" id="reg-name" name="name" class="form-control" required>
                <label for="reg-contrasena">Ingrese una contraseña</label>
                <input type="password" id="reg-contrasena" name="contrasena" class="form-control" required>
                <label for="reg-email">Ingrese el correo electrónico</label>
                <input type="email" id="reg-email" name="email" class="form-control" required>
                <input type="submit" name="registro" value="Registrarse" class="btn btn-primary">
                <div id="registro-message" class="ok" style="display: none;"></div>
            </form>
            <?php include __DIR__ . '/registrar.php'; ?>
        </div>
    </div>

</body>
</html>

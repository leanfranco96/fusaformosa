<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registro'])) {
    $name = trim((string) ($_POST['name'] ?? ''));
    $contrasena = trim((string) ($_POST['contrasena'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    if ($name === '' || $contrasena === '' || $email === '') {
        echo '<h3 class="bad">Por favor complete todos los campos</h3>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<h3 class="bad">Ingrese un correo electrónico válido</h3>';
    } else {
        try {
            $conex = conectarLoginDb();

            $check = $conex->prepare('SELECT 1 FROM usuarios WHERE nombre_usuario = ? OR email = ? LIMIT 1');
            $check->bind_param('ss', $name, $email);
            $check->execute();
            $existe = $check->get_result()->num_rows > 0;
            $check->close();

            if ($existe) {
                echo '<h3 class="bad">El usuario o correo electrónico ya está registrado</h3>';
            } else {
                $hash = password_hash($contrasena, PASSWORD_DEFAULT);

                $stmt = $conex->prepare('INSERT INTO usuarios (nombre_usuario, contrasena, email) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $name, $hash, $email);
                $stmt->execute();
                $stmt->close();

                echo '<h3 class="ok">Se ha registrado correctamente</h3>';
            }

            $conex->close();
        } catch (mysqli_sql_exception $ex) {
            echo '<h3 class="bad">Ha ocurrido un error al registrar el usuario</h3>';
        }
    }
}

<?php
require_once __DIR__ . '/config.php';

iniciarSesionSegura();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'error';
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$email = trim((string) ($_POST['email'] ?? ''));

if ($username === '' || $password === '' || $email === '') {
    $_SESSION['nombre_usuario'] = '';
    $_SESSION['iniciosesion'] = 'error';
    echo 'error';
    exit;
}

try {
    $conn = conectarLoginDb();
    $stmt = $conn->prepare('SELECT nombre_usuario, contrasena FROM usuarios WHERE nombre_usuario = ? AND email = ? LIMIT 1');
    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    $conn->close();

    $esValido = false;
    if ($row !== null) {
        $contrasenaGuardada = (string) $row['contrasena'];
        if (password_get_info($contrasenaGuardada)['algo'] !== null) {
            $esValido = password_verify($password, $contrasenaGuardada);
        } else {
            // Compatibilidad con usuarios previos guardados en texto plano
            $esValido = hash_equals($contrasenaGuardada, $password);
        }
    }

    if ($esValido) {
        session_regenerate_id(true);
        $_SESSION['nombre_usuario'] = $row['nombre_usuario'];
        $_SESSION['iniciosesion'] = 'correcto';
        echo 'correcto';
    } else {
        $_SESSION['nombre_usuario'] = '';
        $_SESSION['iniciosesion'] = 'error';
        echo 'error';
    }
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'error';
}

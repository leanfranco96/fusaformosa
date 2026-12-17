<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

$Apellido = trim((string) ($_POST['Apellido'] ?? ''));
$Nombre = trim((string) ($_POST['Nombre'] ?? ''));
$FechaNacimiento = trim((string) ($_POST['FechaNacimiento'] ?? ''));
$EquipoID = filter_input(INPUT_POST, 'EquipoID', FILTER_VALIDATE_INT);
$Posicion = trim((string) ($_POST['Posicion'] ?? ''));

if ($Apellido === '' || $Nombre === '' || $FechaNacimiento === '' || !$EquipoID || $Posicion === '') {
    http_response_code(400);
    echo 'Todos los campos son obligatorios.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('INSERT INTO jugadores (Apellido, Nombre, FechaNacimiento, EquipoID, Posicion) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssis', $Apellido, $Nombre, $FechaNacimiento, $EquipoID, $Posicion);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Jugador agregado exitosamente.';
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'Error al agregar el jugador.';
}

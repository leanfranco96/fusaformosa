<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

$ID_jugador = filter_input(INPUT_POST, 'ID_jugador', FILTER_VALIDATE_INT);
$Apellido = trim((string) ($_POST['Apellido'] ?? ''));
$Nombre = trim((string) ($_POST['Nombre'] ?? ''));
$FechaNacimiento = trim((string) ($_POST['FechaNacimiento'] ?? ''));
$EquipoID = filter_input(INPUT_POST, 'EquipoID', FILTER_VALIDATE_INT);
$Posicion = trim((string) ($_POST['Posicion'] ?? ''));

if (!$ID_jugador || $Apellido === '' || $Nombre === '' || $FechaNacimiento === '' || !$EquipoID || $Posicion === '') {
    http_response_code(400);
    echo 'Datos incompletos o inválidos.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('UPDATE jugadores SET Apellido = ?, Nombre = ?, FechaNacimiento = ?, EquipoID = ?, Posicion = ? WHERE ID_jugador = ?');
    $stmt->bind_param('sssisi', $Apellido, $Nombre, $FechaNacimiento, $EquipoID, $Posicion, $ID_jugador);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Jugador actualizado exitosamente.';
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'Error al actualizar el jugador.';
}

<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

header('Content-Type: application/json; charset=utf-8');

$ID_jugador = filter_input(INPUT_GET, 'ID_jugador', FILTER_VALIDATE_INT);
if (!$ID_jugador) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de jugador inválido']);
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('SELECT ID_jugador, Apellido, Nombre, FechaNacimiento, EquipoID, Posicion FROM jugadores WHERE ID_jugador = ? LIMIT 1');
    $stmt->bind_param('i', $ID_jugador);
    $stmt->execute();
    $jugador = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $scon->close();

    echo json_encode($jugador ?: []);
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener el jugador']);
}

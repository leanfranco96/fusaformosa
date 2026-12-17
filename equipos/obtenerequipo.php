<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

header('Content-Type: application/json; charset=utf-8');

$ID_Equipo = filter_input(INPUT_GET, 'ID_equipo', FILTER_VALIDATE_INT);
if (!$ID_Equipo) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de equipo inválido']);
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('SELECT ID_equipo, Nombre, Ciudad, Tecnico FROM equipos WHERE ID_equipo = ? LIMIT 1');
    $stmt->bind_param('i', $ID_Equipo);
    $stmt->execute();
    $result = $stmt->get_result();
    $equipo = $result->fetch_assoc();
    $stmt->close();
    $scon->close();

    echo json_encode($equipo ?: []);
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener el equipo']);
}

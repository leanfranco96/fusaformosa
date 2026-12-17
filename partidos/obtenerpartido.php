<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

header('Content-Type: application/json; charset=utf-8');

$ID_partido = filter_input(INPUT_GET, 'ID_partido', FILTER_VALIDATE_INT);
if (!$ID_partido) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de partido inválido']);
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('SELECT ID_partido, EquipoLocalID, EquipoVisitanteID, Fecha, Hora, Lugar, ResultadoLocal, ResultadoVisitante FROM partidos WHERE ID_partido = ? LIMIT 1');
    $stmt->bind_param('i', $ID_partido);
    $stmt->execute();
    $partido = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $scon->close();

    echo json_encode($partido ?: []);
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener el partido']);
}

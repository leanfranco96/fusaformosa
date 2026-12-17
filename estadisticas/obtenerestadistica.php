<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

header('Content-Type: application/json; charset=utf-8');

$ID_estadistica = filter_input(INPUT_GET, 'ID_estadistica', FILTER_VALIDATE_INT);
if (!$ID_estadistica) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de estadística inválido']);
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('SELECT ID_estadistica, JugadorID, PartidoID, Goles, TarjetasAmarillas, TarjetasRojas FROM estadisticas WHERE ID_estadistica = ? LIMIT 1');
    $stmt->bind_param('i', $ID_estadistica);
    $stmt->execute();
    $est = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $scon->close();

    echo json_encode($est ?: []);
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener la estadística']);
}

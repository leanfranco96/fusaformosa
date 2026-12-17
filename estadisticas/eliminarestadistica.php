<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Acceso denegado.';
    exit;
}

$ID_estadistica = filter_input(INPUT_POST, 'ID_estadistica', FILTER_VALIDATE_INT);
if (!$ID_estadistica) {
    http_response_code(400);
    echo 'ID de estadística inválido.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('DELETE FROM estadisticas WHERE ID_estadistica = ?');
    $stmt->bind_param('i', $ID_estadistica);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Estadística eliminada exitosamente.';
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'Error al eliminar la estadística.';
}

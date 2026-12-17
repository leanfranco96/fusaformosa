<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Acceso denegado.';
    exit;
}

$ID_partido = filter_input(INPUT_POST, 'ID_partido', FILTER_VALIDATE_INT);
if (!$ID_partido) {
    http_response_code(400);
    echo 'ID de partido inválido.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('DELETE FROM partidos WHERE ID_partido = ?');
    $stmt->bind_param('i', $ID_partido);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Partido eliminado exitosamente.';
} catch (mysqli_sql_exception $ex) {
    if ((int) $ex->getCode() === 1451) {
        http_response_code(409);
        echo 'No se puede eliminar el partido porque tiene estadísticas asociadas.';
    } else {
        http_response_code(500);
        echo 'Error al eliminar el partido.';
    }
}

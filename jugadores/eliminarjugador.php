<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Acceso denegado.';
    exit;
}

$ID_jugador = filter_input(INPUT_POST, 'ID_jugador', FILTER_VALIDATE_INT);
if (!$ID_jugador) {
    http_response_code(400);
    echo 'ID de jugador inválido.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('DELETE FROM jugadores WHERE ID_jugador = ?');
    $stmt->bind_param('i', $ID_jugador);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Jugador eliminado exitosamente.';
} catch (mysqli_sql_exception $ex) {
    if ((int) $ex->getCode() === 1451) {
        http_response_code(409);
        echo 'No se puede eliminar el jugador porque tiene estadísticas asociadas.';
    } else {
        http_response_code(500);
        echo 'Error al eliminar el jugador.';
    }
}

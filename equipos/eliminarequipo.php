<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Acceso denegado.';
    exit;
}

$ID_equipo = filter_input(INPUT_POST, 'ID_equipo', FILTER_VALIDATE_INT);
if (!$ID_equipo) {
    http_response_code(400);
    echo 'ID de equipo inválido.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('DELETE FROM equipos WHERE ID_equipo = ?');
    $stmt->bind_param('i', $ID_equipo);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Equipo eliminado exitosamente.';
} catch (mysqli_sql_exception $ex) {
    if ((int) $ex->getCode() === 1451) {
        http_response_code(409);
        echo 'No se puede eliminar el equipo porque tiene jugadores o partidos asociados.';
    } else {
        http_response_code(500);
        echo 'Error al eliminar el equipo.';
    }
}

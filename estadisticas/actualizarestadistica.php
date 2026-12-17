<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

$ID_estadistica = filter_input(INPUT_POST, 'ID_estadistica', FILTER_VALIDATE_INT);
$JugadorID = filter_input(INPUT_POST, 'JugadorID', FILTER_VALIDATE_INT);
$PartidoID = filter_input(INPUT_POST, 'PartidoID', FILTER_VALIDATE_INT);
$Goles = filter_input(INPUT_POST, 'Goles', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$TarjetasAmarillas = filter_input(INPUT_POST, 'TarjetasAmarillas', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$TarjetasRojas = filter_input(INPUT_POST, 'TarjetasRojas', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

if (!$ID_estadistica || !$JugadorID || !$PartidoID || $Goles === false || $Goles === null || $TarjetasAmarillas === false || $TarjetasAmarillas === null || $TarjetasRojas === false || $TarjetasRojas === null) {
    http_response_code(400);
    echo 'Datos incompletos o inválidos.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('UPDATE estadisticas SET JugadorID = ?, PartidoID = ?, Goles = ?, TarjetasAmarillas = ?, TarjetasRojas = ? WHERE ID_estadistica = ?');
    $stmt->bind_param('iiiiii', $JugadorID, $PartidoID, $Goles, $TarjetasAmarillas, $TarjetasRojas, $ID_estadistica);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Estadística actualizada exitosamente.';
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'Error al actualizar la estadística.';
}

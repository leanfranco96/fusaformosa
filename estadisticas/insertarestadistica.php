<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

$JugadorID = filter_input(INPUT_POST, 'JugadorID', FILTER_VALIDATE_INT);
$PartidoID = filter_input(INPUT_POST, 'PartidoID', FILTER_VALIDATE_INT);
$Goles = filter_input(INPUT_POST, 'Goles', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$TarjetasAmarillas = filter_input(INPUT_POST, 'TarjetasAmarillas', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$TarjetasRojas = filter_input(INPUT_POST, 'TarjetasRojas', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

if (!$JugadorID || !$PartidoID || $Goles === false || $Goles === null || $TarjetasAmarillas === false || $TarjetasAmarillas === null || $TarjetasRojas === false || $TarjetasRojas === null) {
    http_response_code(400);
    echo 'Todos los campos son obligatorios y deben ser valores válidos.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('INSERT INTO estadisticas (JugadorID, PartidoID, Goles, TarjetasAmarillas, TarjetasRojas) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('iiiii', $JugadorID, $PartidoID, $Goles, $TarjetasAmarillas, $TarjetasRojas);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Estadística agregada exitosamente.';
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'Error al agregar la estadística.';
}

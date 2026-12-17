<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

$ID_partido = filter_input(INPUT_POST, 'ID_partido', FILTER_VALIDATE_INT);
$EquipoLocalID = filter_input(INPUT_POST, 'EquipoLocalID', FILTER_VALIDATE_INT);
$EquipoVisitanteID = filter_input(INPUT_POST, 'EquipoVisitanteID', FILTER_VALIDATE_INT);
$Fecha = trim((string) ($_POST['Fecha'] ?? ''));
$Hora = trim((string) ($_POST['Hora'] ?? ''));
$Lugar = trim((string) ($_POST['Lugar'] ?? ''));
$ResultadoLocal = filter_input(INPUT_POST, 'ResultadoLocal', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$ResultadoVisitante = filter_input(INPUT_POST, 'ResultadoVisitante', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

if (!$ID_partido || !$EquipoLocalID || !$EquipoVisitanteID || $Fecha === '' || $Hora === '' || $Lugar === '' || $ResultadoLocal === false || $ResultadoLocal === null || $ResultadoVisitante === false || $ResultadoVisitante === null) {
    http_response_code(400);
    echo 'Datos incompletos o inválidos.';
    exit;
}

if ($EquipoLocalID === $EquipoVisitanteID) {
    http_response_code(400);
    echo 'El equipo local y el visitante no pueden ser el mismo.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('UPDATE partidos SET EquipoLocalID = ?, EquipoVisitanteID = ?, Fecha = ?, Hora = ?, Lugar = ?, ResultadoLocal = ?, ResultadoVisitante = ? WHERE ID_partido = ?');
    $stmt->bind_param('iisssiii', $EquipoLocalID, $EquipoVisitanteID, $Fecha, $Hora, $Lugar, $ResultadoLocal, $ResultadoVisitante, $ID_partido);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Partido actualizado exitosamente.';
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'Error al actualizar el partido.';
}

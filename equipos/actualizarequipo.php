<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

$ID_equipo = filter_input(INPUT_POST, 'ID_equipo', FILTER_VALIDATE_INT);
$Nombre = trim((string) ($_POST['Nombre2'] ?? ''));
$Ciudad = trim((string) ($_POST['Ciudad2'] ?? ''));
$Tecnico = trim((string) ($_POST['Tecnico2'] ?? ''));

if (!$ID_equipo || $Nombre === '' || $Ciudad === '' || $Tecnico === '') {
    http_response_code(400);
    echo 'Datos incompletos o inválidos.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('UPDATE equipos SET Nombre = ?, Ciudad = ?, Tecnico = ? WHERE ID_equipo = ?');
    $stmt->bind_param('sssi', $Nombre, $Ciudad, $Tecnico, $ID_equipo);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Equipo actualizado exitosamente.';
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'Error al actualizar el equipo.';
}

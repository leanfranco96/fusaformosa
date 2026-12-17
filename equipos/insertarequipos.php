<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

$Nombre = trim((string) ($_POST['Nombre1'] ?? ''));
$Ciudad = trim((string) ($_POST['Ciudad1'] ?? ''));
$Tecnico = trim((string) ($_POST['Tecnico1'] ?? ''));

if ($Nombre === '' || $Ciudad === '' || $Tecnico === '') {
    http_response_code(400);
    echo 'Todos los campos son obligatorios.';
    exit;
}

try {
    $scon = conectarFusaforDb();
    $stmt = $scon->prepare('INSERT INTO equipos (Nombre, Ciudad, Tecnico) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $Nombre, $Ciudad, $Tecnico);
    $stmt->execute();
    $stmt->close();
    $scon->close();

    echo 'Equipo agregado exitosamente.';
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo 'Error al agregar el equipo.';
}

<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_LOGIN = 'login_db';
const DB_FUSAFOR = 'fusafor_bd';

function conectarDb(string $database): mysqli
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, $database);
    $conn->set_charset('utf8mb4');
    return $conn;
}

function conectarLoginDb(): mysqli
{
    return conectarDb(DB_LOGIN);
}

function conectarFusaforDb(): mysqli
{
    return conectarDb(DB_FUSAFOR);
}

function iniciarSesionSegura(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function verificarSesion(bool $esAjax = false): string
{
    iniciarSesionSegura();

    if (empty($_SESSION['iniciosesion']) || $_SESSION['iniciosesion'] !== 'correcto') {
        if ($esAjax) {
            http_response_code(401);
            echo 'Sesión no iniciada o expirada.';
        } else {
            header('Location: index1.php');
        }
        exit;
    }

    return (string) ($_SESSION['nombre_usuario'] ?? '');
}

function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

<?php

declare(strict_types=1);

/**
 * AUTH - Logica de autenticacion
 * Maneja:
 *  - login
 *  - logout
 */

session_start();

// -----------------------------------------------
// 1) Forzar salida JSON UTF-8
// -----------------------------------------------
header("Content-Type: application/json; charset=utf-8");

// -----------------------------------------------
// 2) Funciones auxiliares
// -----------------------------------------------
function json_ok(mixed $data = [], int $code = 200): never
{
    http_response_code($code);
    echo json_encode(['ok' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

function json_error(string $msg, int $code = 400): never
{
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

// -----------------------------------------------
// 3) Cargar archivo JSON (DB)
// -----------------------------------------------
const DB_PATH = __DIR__ . '/storage/data.json';

if (!file_exists(DB_PATH)) {
    json_error("Archivo data.json no existe en el servidor.");
}

$users = json_decode((string) file_get_contents(DB_PATH), true);
if (!is_array($users)) {
    json_error("Error al leer los usuarios alamacenados.");
}

// -----------------------------------------------
// 4) Obtener datos de entrada (JSON o POST)
// -----------------------------------------------
$raw = file_get_contents('php://input');
$payload = $raw !== "" ? json_decode($raw, true) : [];
if (!is_array($payload)) $payload = [];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// -----------------------------------------------
// ACCION: LOGIN
// POST /auth.php?action=login
// -----------------------------------------------
if ($method === 'POST' && $action === 'login') {
    $email = trim((string) ($payload['email']) ?? '');
    $password = trim((string) ($payload['password'] ?? ''));

    if ($email === '' || $password === '') {
        json_error("El email y la contraseña son obligatorios.", 422);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_error("Email no valido.", 422);
    }

    $emailNorm = mb_strtolower($email);
    $usuarioEncontrado = null;

    foreach ($users as $user) {
        if (mb_strtolower($user['email']) === $emailNorm) {
            $usuarioEncontrado = $user;
            break;
        }
    }

    if (!$usuarioEncontrado) {
        json_error("Credenciales incorrectas.", 401);
    }

    if (!password_verify($password, $usuarioEncontrado['password'])) {
        json_error("Contraseña incorrecta.", 401);
    }

    // Guardar sesión
    $_SESSION['user'] = [
        'id'     => $usuarioEncontrado['id'],
        'nombre' => $usuarioEncontrado['nombre'],
        'email'  => $usuarioEncontrado['email'],
        'rol'    => $usuarioEncontrado['rol']
    ];

    json_ok([
        'id' => $usuarioEncontrado['id'],
        'nombre' => $usuarioEncontrado['nombre'],
        'email' => $usuarioEncontrado['email'],
        'rol' => $usuarioEncontrado['rol']
    ]);
}

// -----------------------------------------------
// ACCION: LOGOUT
// GET /auth.php?action=logout
// -----------------------------------------------
if ($method === 'GET' && $action === 'logout') {
    session_unset();
    session_destroy();
    json_ok("Sesión cerrada correctamente.");
}

// -----------------------------------------------
// ACTION: ME
// GET /auth.php=action=me
// -----------------------------------------------
if ($method === 'GET' && $action === 'me') {
    if (!isset($_SESSION['id'])) {
        json_error("No hay sesión activa.", 401);
    }

    json_ok([
        'id' => $_SESSION['id'],
        'nombre' => $_SESSION['nombre'],
        'email' => $_SESSION['email'],
        'rol' => $_SESSION['rol']
    ]);
}

// -----------------------------------------------
// ACCION NO SOPORTADA
// -----------------------------------------------
json_error("Acción no soportada. Use login | logout | me");

<?php

declare(strict_type=1);

/**
 * Mini API REST JSON
 * CRUD de usuarios usando archivo JSON como "base de datos"
 * Ahora con:
 *  - id unico autogenerado
 *  - password (hasheada)
 *  - rol (admin|user)
 *  - CRUD basado en id, no index
 */

// -----------------------------------------------
// 1) Forzar salida JSON UTF-8
// -----------------------------------------------
header('Content-Type: application/json; charset=utf-8');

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
// 3) Cargar y guardar archivo JSON (DB)
// -----------------------------------------------
const DB_PATH = __DIR__ . '/storage/data.json';

if (!file_exists(DB_PATH)) {
    file_put_contents(DB_PATH, "[]");
}

$users = json_decode((string) file_get_contents(DB_PATH), true);
if (!is_array($users)) $users = [];

function save_users(array $users): void
{
    file_put_contents(DB_PATH, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// -----------------------------------------------
// 4) Obtener datos de entrada (JSON o POST)
// -----------------------------------------------
$raw = file_get_contents('php://input');
$payload = $raw !== "" ? json_decode($raw, true) : [];
if (!is_array($payload)) $payload = [];

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? 'list';

// -----------------------------------------------
// 5) Buscar usuario por ID
// -----------------------------------------------
function find_user_by_id(array $users, int $id): ?array
{
    foreach ($users as $user) {
        if ((int) $user['id'] === $id) return $user;
    }
    return null;
}

// -----------------------------------------------
// ACCION: LISTAR
// GET /api.php?action=list
// -----------------------------------------------
if ($method === 'GET' && $action === 'list') {
    json_ok($users);
}

// -----------------------------------------------
// ACCION: CREAR
// POST /api.php?action=create
// Campos: nombre, email, password, rol
// -----------------------------------------------
if ($method === 'POST' && $action === 'create') {
    $nombre = trim((string) ($payload['nombre'] ?? ''));
    $email = trim((string) ($payload['email'] ?? ''));
    $password = trim((string) ($payload['password'] ?? ''));
    $rol = trim((string) ($payload['rol'] ?? ''));

    if ($nombre === '' || $email === '' || $password === '' || $rol === '') {
        json_error("Todos los campos * son obligatorios.", 422);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_error("Email no valido.", 422);
    }

    if (!in_array($rol, ['admin', 'user'], true)) {
        json_error("Rol invalido. Solo 'admin' o 'user'.");
    }

    if (mb_strlen($nombre) > 60) {
        json_error("El nombre no puede exceder 60 caracteres.");
    }

    if (mb_strlen($email) > 120) {
        json_error("El nombre no puede exceder 120 caracteres.");
    }

    foreach ($users as $user) {
        if (mb_strtolower($user['email']) === mb_strtolower($email)) {
            json_error("Ya existe un usuario con ese email.", 409);
        }
    }

    $maxId = 0;
    foreach ($users as $u) {
        if ($u['id'] > $maxId) $maxId = $u['id'];
    }
    $nuevoId = $maxId + 1;

    $nuevo = [
        'id' => $nuevoId,
        'nombre' => $nombre,
        'email' => mb_strtolower($email),
        'password' => password_hash($password, PASSWORD_BCRYPT),
        'rol' => $rol
    ];

    $users[] = $nuevo;
    save_users($users);

    json_ok($users, 201);
}

// -----------------------------------------------
// ACCION: DELETE
// POST /api.php?action=delete
// Param: id
// -----------------------------------------------
if ($method === 'POST' && $action === 'delete') {
    $id = (int) ($payload['id'] ?? 0);

    if ($id <= 0) json_error("ID invalido.", 422);

    $encontrado = false;
    foreach ($users as $i => $user) {
        if ((int) $user['id'] === $id) {
            unset($users[$i]);
            $encontrado = true;
        }
    }

    if (!$encontrado) json_error("Usuario no encontrado.", 404);

    $users = array_values($users);
    save_users($users);

    json_ok($users);
}

// ACCION: UPDATE
// POST /api.php?action=update
// Param: id + campos a actualizar
// -----------------------------------------------
if ($method === 'POST' && $action === 'update') {
    $id = (int) ($payload['id'] ?? 0);

    if ($id <= 0) json_error("ID inválido.", 422);

    $nombre = trim((string) ($payload['nombre'] ?? ''));
    $email = trim((string) ($payload['email'] ?? ''));
    $rol = trim((string) ($payload['rol'] ?? ''));

    if ($nombre === '' || $email === '' || $rol === '') {
        json_error("Todos los campos * son obligatorios.", 422);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_error("Email no válido.", 422);
    }

    if (!in_array($rol, ['admin', 'user'], true)) {
        json_error("Rol inválido. Solo 'admin' o 'user'.");
    }

    if (mb_strlen($nombre) > 60) {
        json_error("El nombre no puede exceder 60 caracteres.");
    }

    if (mb_strlen($email) > 120) {
        json_error("El email no puede exceder 120 caracteres.");
    }

    $actualizado = false;

    foreach ($users as &$user) {
        if ((int) $user['id'] === $id) {

            if (mb_strtolower($user['email']) !== mb_strtolower($email)) {
                foreach ($users as $u) {
                    if (mb_strtolower($u['email']) === mb_strtolower($email)) {
                        json_error("Ya existe un usuario con ese email.", 409);
                    }
                }
            }

            $user['nombre'] = $nombre;
            $user['email'] = mb_strtolower($email);
            $user['rol'] = $rol;

            $actualizado = true;
            break;
        }
    }

    unset($user);

    if (!$actualizado) json_error("Usuario no encontrado.", 404);

    save_users($users);
    json_ok($users);
}

// -----------------------------------------------
// ACCION NO SOPORTADA
// -----------------------------------------------
json_error("Acción no soportada. Use list | create | update | delete");

<?php

declare(strict_types=1);

require_once __DIR__ . '/../auth_guard.php';

require_admin();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Mini CRUD AJAX (fetch + JSON)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="assets/img/ar-logo.png">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <header>
        <h1>Mini CRUD con fetch() (sin Base de Datos)</h1>
    </header>

    <main class="zona-principal" tabindex="-1">
        <p class="app-descripcion">
            Esta pantalla usa JavaScript para hablar con la API PHP y actualizar la tabla sin recargar la página.
        </p>
        <div id="msg-crud" class="mensajes-estado" role="status" aria-live="polite" aria-atomic="true"></div>
        <div class="main-content">
            <section class="bloque-formulario" aria-labelledby="titulo-formulario">
                <h3 id="titulo-formulario">Agregar nuevo usuario</h3>

                <form id="formCreate" class="formulario-alta-usuario" autocomplete="on" novalidate>
                    <div class="form-row">
                        <label for="campo-nombre" class="form-label">Nombre *</label>
                        <input id="campo-nombre" name="nombre" class="form-input" type="text" required minlength="2"
                            maxlength="60" placeholder="Ana" autocomplete="name" inputmode="text">
                    </div>
                    <div class="form-row">
                        <label for="campo-email" class="form-label">Email *</label>
                        <input id="campo-email" name="email" class="form-input" type="email" required maxlength="120"
                            placeholder="ejemplo@correo.com" autocomplete="email" inputmode="email">
                    </div>
                    <div class="form-row">
                        <label for="campo-password" class="form-label">Contraseña *</label>
                        <input id="campo-password" name="password" class="form-input" required minlength="8" placeholder="contraseña">
                    </div>
                    <div class="form-row">
                        <label for="campo-rol" class="form-label">Rol</label>
                        <select class="form-input" name="campo-rol" id="campo-rol">
                            <option value="admin">admin</option>
                            <option value="user">user</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="boton-primario" onclick="clearForm()">Nuevo</button>
                        <button id="boton-agregar-usuario" type="submit" class="boton-primario">
                            Agregar usuario
                        </button>
                        <button id="boton-guardar-cambios" type="submit" class="boton-primario" hidden>
                            Guardar cambios
                        </button>
                        <span id="indicador-cargando" class="indicador-cargando" aria-hidden="true" hidden>
                            Cargando...
                        </span>
                    </div>
                </form>
            </section>

            <section class="bloque-listado" aria-labelledby="titulo-listado">
                <h3 id="titulo-listado">Listado de usuarios</h3>
                <div class="tabla-contenedor" role="region" aria-labelledby="titulo-listado">
                    <table class="tabla-usuarios">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Email</th>
                                <th scope="col">Rol</th>
                                <th scope="col">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            <tr id="fila-estado-vacio" class="fila-estado-vacio">
                                <td colspan="5"><em>No hay usuarios registrados todavía.</em></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
        <p><a href="/index.php">Ir a Parte 1 (clásica sin AJAX)</a></p>
        <br>
        <p><a href="logout.php">Cerrar sesión</a></p>
    </main>

    <footer>
        <p>&copy; 2025 - Proyecto Mini CRUD Ajax II | Alizon Rosales 2 DAW</p>
    </footer>

    <script src="assets/js/main.js" defer></script>
</body>

</html>
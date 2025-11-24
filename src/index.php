<?php

declare(strict_types=1);

require_once __DIR__ . '/auth_guard.php';

require_login();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="public/assets/img/ar-logo.png">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <title>Mini CRUD (Parte 1)</title>
</head>

<body>

    <header>
        <h1>Mini CRUD en JSON (sin Base de Datos) — Parte 1</h1>
    </header>

    <main class="centered">
        <div class="content">
            <p>Servidor PHP 8.4 funcionando dentro de Docker.</p>
            <?php if ($_SESSION['user']['rol'] === 'admin') { ?>
                <p><a href="public/index_ajax.php">Ir al CRUD de usuarios</a></p>
            <?php } else { ?>
                <p><a href="public/sociograma.php">Ir a sociograma</a></p>
            <?php } ?>
        </div>
        <br>
        <p><a href="/public/logout.php">Cerrar sesión</a></p>
    </main>

    <footer>
        <p>&copy; 2025 - Proyecto Mini CRUD Ajax II | Alizon Rosales 2 DAW</p>
    </footer>
</body>

</html>
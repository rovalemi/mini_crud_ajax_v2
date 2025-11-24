<?php

declare(strict_types=1);

// session_start();

// Si ya hay sesión, redirigir segun su rol
if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] === 'admin') {
        header("Location: index_ajax.html");
    } else {
        header("Location: sociograma.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <link rel="icon" type="image/png" href="assets/img/ar-logo.png">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="login-body">
    <main class="login-main">
        <div>
            <div class="title-container">
                <h1>Iniciar sesión</h1>
            </div>
            <div class="form-container">
                <form id="formLogin" autocomplete="off" novalidate>
                    <label>Email</label>
                    <input type="email" name="email" id="email" required value="admin@monlau.com">

                    <label>Contraseña</label>
                    <input type="password" name="password" id="password" required minlength="4" value="Admin123!">

                    <button type="submit">Entrar</button>
                </form>

                <div id="msg" role="status"></div>
            </div>
        </div>
    </main>

    <script src="assets/js/login.js"></script>
</body>

</html>
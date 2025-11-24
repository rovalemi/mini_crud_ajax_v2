<?php

declare(strict_types=1);

session_start();

function require_login(): void
{
    if (!isset($_SESSION['user'])) {
        header("Location: /public/login.php");
        exit;
    }
}

function require_admin(): void
{
    require_login();

    if ($_SESSION['user']['rol'] !== 'admin') {
        header("Location: /index.php");
        exit;
    }
}

function require_user(): void
{
    require_login();

    if ($_SESSION['user']['rol'] !== 'user') {
        header("Location: /index.php");
        exit;
    }
}

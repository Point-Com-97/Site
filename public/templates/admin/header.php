<?php
require_once __DIR__ . '/../../../src/config/session.php';
require_once __DIR__ . '/../../../src/php/Csrf.php';
require_once __DIR__ . '/../../../src/php/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$csrf_logout = generer_csrf_token();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/assets/image/ico.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/main.css?v=2.37">
    <link rel="stylesheet" href="/assets/vendor/quill/quill.snow.css">
     <title>Admin - Point Com</title>
</head>

<body>
    <nav class="navbar sticky-top navbar-expand-lg bg-primary navbar-animate" id="navbar">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggler"
                aria-controls="navbarToggler" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarToggler">
                <a class="navbar-brand" href="/admin/dashboard.php">
                    <img src="/assets/image/logo.webp" alt="Logo" class="logo">
                </a>
                <ul class="navbar-nav flex-grow-1 justify-content-xl-between my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                    <li class="nav-item">
                        <a class="nav-link" id="nav-item" aria-current="page" href="/" target="_blank" rel="noopener noreferrer">Voir Site</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="nav-item" aria-current="page" href="/admin/dashboard.php">Tableau de bord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="nav-item" href="/admin/media/media-index.php">Médiathèque</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 nav-underline">
                    <li class="nav-item">
                        <form method="post" action="/admin/logout.php" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf_logout) ?>">
                            <button type="submit" class="btn btn-danger" id="nav-item" title="Déconnexion">
                                <i class="bi bi-x-circle-fill"></i>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="toast-container position-fixed top-0 end-0 p-3" id="toast-container"></div>
    <main class="container-fluid py-2">

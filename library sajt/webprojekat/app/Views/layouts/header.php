<?php

use App\Core\Auth;
use App\Core\Session;
use App\Models\Notification;

$currentUrl = isset($_GET['url']) ? $_GET['url'] : '';
$notificationCount = Auth::check() ? Notification::countUnread(Auth::id()) : 0;
?>
<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Biblioteka') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link href="<?= APP_URL ?>/css/style.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/css/animations.css" rel="stylesheet">
    <script src="<?= APP_URL ?>/js/qrcode.min.js"></script>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-library sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= APP_URL ?>/">
                <i class="bi bi-book-half me-2 fs-4"></i>
                <span class="brand-text">Biblioteka</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentUrl === '' ? 'active' : '' ?>" href="<?= APP_URL ?>/">
                            <i class="bi bi-house-door me-1"></i>Početna
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($currentUrl, 'books') ? 'active' : '' ?>"
                            href="<?= APP_URL ?>/books">
                            <i class="bi bi-collection me-1"></i>Katalog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentUrl === 'about' ? 'active' : '' ?>" href="<?= APP_URL ?>/about">
                            <i class="bi bi-info-circle me-1"></i>O nama
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentUrl === 'contact' ? 'active' : '' ?>"
                            href="<?= APP_URL ?>/contact">
                            <i class="bi bi-envelope me-1"></i>Kontakt
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentUrl === 'map' ? 'active' : '' ?>" href="<?= APP_URL ?>/map">
                            <i class="bi bi-map me-1"></i>Mapa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($currentUrl, 'books/scan') ? 'active' : '' ?>"
                            href="<?= APP_URL ?>/books/scan">
                            <i class="bi bi-qr-code-scan me-1"></i>Skeniraj
                        </a>
                    </li>
                </ul>

                <!-- Search bar -->
                <form class="d-flex me-3 search-form" action="<?= APP_URL ?>/books/search" method="GET">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="q" placeholder="Pretraži knjige..."
                            value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                        <button class="btn btn-outline-light" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <ul class="navbar-nav">
                    <?php if (Auth::check()): ?>
                        <?php if (Auth::isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= APP_URL ?>/admin">
                                    <i class="bi bi-shield-lock me-1"></i>Admin
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (Auth::isLibrarian()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= APP_URL ?>/librarian">
                                    <i class="bi bi-clipboard-data me-1"></i>Bibliotekar
                                </a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>
                                <?= htmlspecialchars($_SESSION['user_name'] ?? 'Korisnik') ?>
                                <?php if ($notificationCount > 0): ?>
                                    <span
                                        class="badge bg-danger rounded-pill notification-badge"><?= $notificationCount ?></span>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/profile"><i
                                            class="bi bi-person me-2"></i>Moj profil</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/my-card"><i
                                            class="bi bi-person-badge me-2"></i>Članska kartica</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/my-books"><i
                                            class="bi bi-journal-bookmark me-2"></i>Moje knjige</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/reading-progress"><i
                                            class="bi bi-journal-text me-2"></i>Pracenje citanja</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/my-reservations"><i
                                            class="bi bi-bookmark-star me-2"></i>Rezervacije</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/my-history"><i
                                            class="bi bi-clock-history me-2"></i>Istorija</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/recommendations"><i
                                            class="bi bi-lightbulb me-2"></i>Preporuke</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/chat"><i
                                            class="bi bi-chat-dots me-2"></i>Poruke</a></li>
                                <li>
                                    <a class="dropdown-item" href="<?= APP_URL ?>/notifications">
                                        <i class="bi bi-bell me-2"></i>Obaveštenja
                                        <?php if ($notificationCount > 0): ?>
                                            <span class="badge bg-danger rounded-pill"><?= $notificationCount ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/logout"><i
                                            class="bi bi-box-arrow-right me-2"></i>Odjavi se</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentUrl === 'login' ? 'active' : '' ?>" href="<?= APP_URL ?>/login">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Prijava
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm ms-2 mt-1" href="<?= APP_URL ?>/register">
                                <i class="bi bi-person-plus me-1"></i>Registracija
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    <div class="container mt-3">
        <?php if (Session::hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= Session::getFlash('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (Session::hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= Session::getFlash('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <main>
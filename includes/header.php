<?php
/**
 * Cabecera común: <head>, sidebar y topbar del dashboard (Bootstrap 5).
 * Variables esperadas: $pageTitle (string), $activePage ('inicio'|'tiendas'|'titulos').
 */
require_once __DIR__ . '/../config/app.php';

$pageTitle  = $pageTitle  ?? 'BookManager';
$activePage = $activePage ?? 'inicio';

$menu = [
    'inicio'  => ['Inicio',  'bi-speedometer2', BASE_URL . 'index.php'],
    'tiendas' => ['Tiendas', 'bi-shop',         BASE_URL . 'views/tiendas/index.php'],
    'titulos' => ['Títulos', 'bi-book',         BASE_URL . 'views/titulos/index.php'],
];
$flash = obtenerFlash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · BookManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
</head>
<body>
<div class="d-flex" id="wrapper">

    <!-- ============ Sidebar ============ -->
    <nav class="sidebar" id="sidebar">
        <a class="sidebar-brand" href="<?= BASE_URL ?>index.php">
            <i class="bi bi-journal-bookmark-fill"></i>
            <span>BookManager</span>
        </a>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Gestión</div>
        <ul class="nav flex-column">
            <?php foreach ($menu as $clave => [$texto, $icono, $url]): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === $clave ? 'active' : '' ?>" href="<?= e($url) ?>">
                        <i class="bi <?= $icono ?>"></i><span><?= e($texto) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <hr class="sidebar-divider">
        <div class="sidebar-footer small">Proyecto Final · PHP POO + PDO</div>
    </nav>

    <!-- ============ Contenido ============ -->
    <div class="content-wrapper flex-grow-1">
        <header class="topbar shadow-sm">
            <button class="btn btn-link text-secondary d-lg-none" id="toggleSidebar" aria-label="Menú">
                <i class="bi bi-list fs-4"></i>
            </button>
            <h1 class="h5 mb-0 text-gray-800"><?= e($pageTitle) ?></h1>
            <span class="ms-auto text-muted small d-none d-sm-inline">
                <i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y') ?>
            </span>
        </header>

        <main class="container-fluid py-4">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['tipo']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['mensaje']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>

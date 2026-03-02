<?php
/**
 * CEEL MACAAN - Layout Template
 */
defined('CEEL_MACAAN') or die('Direct access not permitted');

$user = currentUser();
$pageTitle = $pageTitle ?? 'Dashboard';
$uri = $_SERVER['REQUEST_URI'] ?? '';
$path = parse_url($uri, PHP_URL_PATH) ?? '';
$isActive = function($seg) use ($path) { return strpos($path, $seg) !== false; };
$isDashboard = $isActive('/dashboard') || rtrim($path, '/') === rtrim(BASE_URL, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?> - CEEL MACAAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex">
    <div class="sidebar-overlay d-lg-none" id="sidebarOverlay" aria-hidden="true"></div>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="<?= BASE_URL ?>/dashboard"><i class="bi bi-droplet-fill me-2"></i>CEEL MACAAN</a>
        </div>
        <nav class="sidebar-nav">
            <a class="sidebar-link <?= $isDashboard ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard"><i class="bi bi-grid"></i><span>Dashboard</span></a>
            <a class="sidebar-link <?= $isActive('/customers') ? 'active' : '' ?>" href="<?= BASE_URL ?>/customers"><i class="bi bi-people"></i><span>Customers</span></a>
            <a class="sidebar-link <?= $isActive('/readings') ? 'active' : '' ?>" href="<?= BASE_URL ?>/readings"><i class="bi bi-speedometer2"></i><span>Readings</span></a>
            <a class="sidebar-link <?= $isActive('/bills') ? 'active' : '' ?>" href="<?= BASE_URL ?>/bills"><i class="bi bi-receipt"></i><span>Bills</span></a>
            <a class="sidebar-link <?= $isActive('/reports') ? 'active' : '' ?>" href="<?= BASE_URL ?>/reports"><i class="bi bi-graph-up"></i><span>Reports</span></a>
            <?php if (isAdmin()): ?>
            <a class="sidebar-link <?= $isActive('/settings') ? 'active' : '' ?>" href="<?= BASE_URL ?>/settings"><i class="bi bi-gear"></i><span>Settings</span></a>
            <?php endif; ?>
        </nav>
    </aside>

    <!-- Main content wrapper -->
    <div class="main-wrapper flex-grow-1">
        <header class="topbar">
            <button class="sidebar-toggle d-lg-none btn btn-link" type="button" aria-label="Toggle menu" id="sidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>
            <h5 class="mb-0"><?= e($pageTitle) ?></h5>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small"><?= e($user['full_name'] ?? '') ?></span>
                <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </header>

        <main class="main-content">
        <?php $f = flash(); if ($f): ?>
        <div class="alert alert-<?= $f['type'] === 'error' ? 'danger' : $f['type'] ?> alert-dismissible">
            <?= e($f['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/app.js"></script>
    <script>
        (function() {
            var sidebar = document.getElementById('sidebar');
            var toggle = document.getElementById('sidebarToggle');
            var overlay = document.getElementById('sidebarOverlay');
            function openSidebar() { sidebar?.classList.add('show'); overlay?.classList.add('show'); }
            function closeSidebar() { sidebar?.classList.remove('show'); overlay?.classList.remove('show'); }
            toggle?.addEventListener('click', function() { sidebar?.classList.contains('show') ? closeSidebar() : openSidebar(); });
            overlay?.addEventListener('click', closeSidebar);
        })();
    </script>
    <?= $scripts ?? '' ?>
</body>
</html>

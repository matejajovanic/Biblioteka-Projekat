<?php $currentUrl = isset($_GET['url']) ? $_GET['url'] : ''; ?>
<div class="sidebar">
    <h6 class="px-3 mb-3 text-muted text-uppercase small">Admin panel</h6>
    <nav class="nav flex-column">
        <a class="nav-link <?= $currentUrl === 'admin' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin">
            <i class="bi bi-speedometer2"></i>Kontrolna tabla
        </a>
        <a class="nav-link <?= str_starts_with($currentUrl, 'admin/librarians') ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/librarians">
            <i class="bi bi-person-badge"></i>Bibliotekari
        </a>
        <a class="nav-link <?= $currentUrl === 'admin/statistics' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/statistics">
            <i class="bi bi-graph-up"></i>Statistike
        </a>
        <a class="nav-link <?= $currentUrl === 'admin/settings' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/settings">
            <i class="bi bi-gear"></i>Podešavanja
        </a>
        <hr class="mx-3">
        <a class="nav-link" href="<?= APP_URL ?>/librarian">
            <i class="bi bi-clipboard-data"></i>Bibliotekar panel
        </a>
    </nav>
</div>

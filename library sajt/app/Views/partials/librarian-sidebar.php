<?php $currentUrl = isset($_GET['url']) ? $_GET['url'] : ''; ?>
<div class="sidebar">
    <h6 class="px-3 mb-3 text-muted text-uppercase small">Bibliotekar panel</h6>
    <nav class="nav flex-column">
        <a class="nav-link <?= $currentUrl === 'librarian' ? 'active' : '' ?>" href="<?= APP_URL ?>/librarian">
            <i class="bi bi-speedometer2"></i>Kontrolna tabla
        </a>
        <a class="nav-link <?= str_starts_with($currentUrl, 'librarian/books') ? 'active' : '' ?>" href="<?= APP_URL ?>/librarian/books">
            <i class="bi bi-book"></i>Knjige
        </a>
        <a class="nav-link <?= str_starts_with($currentUrl, 'librarian/loans') ? 'active' : '' ?>" href="<?= APP_URL ?>/librarian/loans">
            <i class="bi bi-journal-arrow-up"></i>Zaduživanja
        </a>
        <a class="nav-link <?= str_starts_with($currentUrl, 'librarian/reservations') ? 'active' : '' ?>" href="<?= APP_URL ?>/librarian/reservations">
            <i class="bi bi-bookmark-star"></i>Rezervacije
        </a>
        <a class="nav-link <?= str_starts_with($currentUrl, 'librarian/members') ? 'active' : '' ?>" href="<?= APP_URL ?>/librarian/members">
            <i class="bi bi-people"></i>Članovi
        </a>
        <a class="nav-link <?= str_starts_with($currentUrl, 'librarian/chat') ? 'active' : '' ?>" href="<?= APP_URL ?>/librarian/chat">
            <i class="bi bi-chat-dots"></i>Poruke
            <?php
            $unreadMsg = \App\Models\Message::countUnreadForLibrarians();
            if ($unreadMsg > 0): ?>
                <span class="badge bg-danger rounded-pill ms-1"><?= $unreadMsg ?></span>
            <?php endif; ?>
        </a>
    </nav>
</div>

<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-bell me-2 text-primary-custom"></i>Obaveštenja</h1>

    <?php if (empty($notifications)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-bell-slash fs-1 d-block mb-3"></i>
            <h5>Nema obaveštenja</h5>
        </div>
    <?php else: ?>
        <div class="card card-no-hover">
            <?php foreach ($notifications as $notif): ?>
                <div class="notification-item <?= !$notif->is_read ? 'unread' : '' ?>" data-id="<?= $notif->id ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <?php
                            $icons = [
                                'reminder' => 'bi-clock text-warning',
                                'reservation' => 'bi-bookmark-star text-primary',
                                'general' => 'bi-info-circle text-info',
                                'penalty' => 'bi-exclamation-triangle text-danger',
                                'new_book' => 'bi-book text-success',
                            ];
                            $icon = $icons[$notif->type] ?? 'bi-bell text-secondary';
                            ?>
                            <i class="bi <?= $icon ?> me-2"></i>
                            <strong><?= htmlspecialchars($notif->title) ?></strong>
                            <p class="mb-0 mt-1 text-muted"><?= htmlspecialchars($notif->message) ?></p>
                        </div>
                        <small class="text-muted text-nowrap ms-3"><?= date('d.m.Y H:i', strtotime($notif->created_at)) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
// Mark notifications as read when visible
document.querySelectorAll('.notification-item.unread').forEach(item => {
    const id = item.dataset.id;
    fetch('<?= APP_URL ?>/notifications/read', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'notification_id=' + id + '&csrf_token=<?= $csrf_token ?>'
    }).then(() => item.classList.remove('unread'));
});
</script>

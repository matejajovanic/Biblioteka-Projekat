<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4">
                <i class="bi bi-chat-dots me-2"></i>Poruke korisnika
                <?php if ($unread > 0): ?>
                    <span class="badge bg-danger"><?= $unread ?> nepročitano</span>
                <?php endif; ?>
            </h1>

            <?php if (empty($messages)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-chat-square-text fs-1 d-block mb-3"></i>
                    <h5>Nema poruka</h5>
                </div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($messages as $msg): ?>
                        <a href="<?= APP_URL ?>/librarian/chat/thread?id=<?= $msg->id ?>" class="list-group-item list-group-item-action <?= !$msg->is_read ? 'list-group-item-warning' : '' ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong><?= htmlspecialchars($msg->first_name . ' ' . $msg->last_name) ?></strong>
                                    <small class="text-muted">(<?= htmlspecialchars($msg->email) ?>)</small>
                                    <?php if ($msg->subject): ?>
                                        <br><span class="fw-semibold"><?= htmlspecialchars($msg->subject) ?></span>
                                    <?php endif; ?>
                                    <p class="mb-0 text-muted small mt-1"><?= htmlspecialchars(mb_substr($msg->message, 0, 120)) ?>...</p>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted"><?= date('d.m.Y H:i', strtotime($msg->created_at)) ?></small>
                                    <?php if (!$msg->is_read): ?>
                                        <br><span class="badge bg-danger">Novo</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
                <?php include VIEWS_PATH . '/partials/pagination.php'; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

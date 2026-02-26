<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <a href="<?= APP_URL ?>/librarian/chat" class="text-muted mb-3 d-inline-block"><i class="bi bi-arrow-left me-1"></i>Nazad</a>

            <?php if ($thread['parent']): ?>
                <h4 class="mb-4">
                    <i class="bi bi-chat-dots me-2"></i>
                    <?= htmlspecialchars($thread['parent']->subject ?? 'Razgovor') ?>
                    <small class="text-muted"> - <?= htmlspecialchars($thread['parent']->first_name . ' ' . $thread['parent']->last_name) ?></small>
                </h4>

                <!-- Original message -->
                <div class="card card-no-hover mb-3 border-start border-3 border-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>
                                <?= htmlspecialchars($thread['parent']->first_name . ' ' . $thread['parent']->last_name) ?>
                                <span class="badge bg-info ms-1">Član</span>
                            </strong>
                            <small class="text-muted"><?= date('d.m.Y H:i', strtotime($thread['parent']->created_at)) ?></small>
                        </div>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($thread['parent']->message)) ?></p>
                    </div>
                </div>

                <!-- Replies -->
                <?php foreach ($thread['replies'] as $reply): ?>
                    <div class="card card-no-hover mb-2 <?= $reply->role !== 'user' ? 'border-start border-3 border-success' : 'border-start border-3 border-info' ?>">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small>
                                    <strong><?= htmlspecialchars($reply->first_name . ' ' . $reply->last_name) ?></strong>
                                    <span class="badge bg-<?= $reply->role === 'user' ? 'info' : 'success' ?> ms-1" style="font-size: 0.65rem;">
                                        <?= $reply->role === 'user' ? 'Član' : 'Bibliotekar' ?>
                                    </span>
                                </small>
                                <small class="text-muted"><?= date('d.m.Y H:i', strtotime($reply->created_at)) ?></small>
                            </div>
                            <p class="mb-0 small"><?= nl2br(htmlspecialchars($reply->message)) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Reply form -->
                <div class="card card-no-hover mt-3">
                    <div class="card-body">
                        <h6><i class="bi bi-reply me-2"></i>Odgovori korisniku</h6>
                        <form method="POST" action="<?= APP_URL ?>/librarian/chat/reply">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <input type="hidden" name="parent_id" value="<?= $messageId ?>">
                            <div class="mb-3">
                                <textarea class="form-control" name="message" rows="3" required placeholder="Napišite odgovor korisniku..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-send me-1"></i>Pošalji odgovor
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

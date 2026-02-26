<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="<?= APP_URL ?>/chat" class="text-muted mb-3 d-inline-block"><i class="bi bi-arrow-left me-1"></i>Nazad na poruke</a>

            <?php if ($thread['parent']): ?>
                <h1 class="mb-4">
                    <i class="bi bi-chat-dots me-2 text-primary-custom"></i>
                    <?= htmlspecialchars($thread['parent']->subject ?? 'Razgovor') ?>
                </h1>

                <!-- Original message -->
                <div class="card card-no-hover mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>
                                <i class="bi bi-person-circle me-1"></i>
                                <?= htmlspecialchars($thread['parent']->first_name . ' ' . $thread['parent']->last_name) ?>
                                <span class="badge bg-<?= $thread['parent']->role === 'user' ? 'info' : 'success' ?> ms-1">
                                    <?= $thread['parent']->role === 'user' ? 'Član' : 'Bibliotekar' ?>
                                </span>
                            </strong>
                            <small class="text-muted"><?= date('d.m.Y H:i', strtotime($thread['parent']->created_at)) ?></small>
                        </div>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($thread['parent']->message)) ?></p>
                    </div>
                </div>

                <!-- Replies -->
                <?php foreach ($thread['replies'] as $reply): ?>
                    <?php $isMe = $reply->user_id === \App\Core\Auth::id(); ?>
                    <div class="card card-no-hover mb-2 <?= $reply->role !== 'user' ? 'border-start border-3 border-success' : '' ?>">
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
                        <form method="POST" action="<?= APP_URL ?>/chat/reply">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <input type="hidden" name="parent_id" value="<?= $messageId ?>">
                            <div class="mb-3">
                                <textarea class="form-control" name="message" rows="2" required placeholder="Napišite odgovor..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-reply me-1"></i>Odgovori
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

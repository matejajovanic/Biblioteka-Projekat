<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-chat-dots me-2 text-primary-custom"></i>Poruke bibliotekaru</h1>

    <!-- New message -->
    <div class="card card-no-hover mb-4">
        <div class="card-body">
            <h5 class="mb-3"><i class="bi bi-pencil-square me-2"></i>Nova poruka</h5>
            <form method="POST" action="<?= APP_URL ?>/chat/send">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="mb-3">
                    <label class="form-label">Tema</label>
                    <input type="text" class="form-control" name="subject" placeholder="npr. Dostupnost knjige, Preporuka...">
                </div>
                <div class="mb-3">
                    <label class="form-label">Poruka *</label>
                    <textarea class="form-control" name="message" rows="3" required placeholder="Napišite poruku bibliotekaru..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-2"></i>Pošalji
                </button>
            </form>
        </div>
    </div>

    <!-- Conversations -->
    <h5 class="mb-3">Moje poruke</h5>
    <?php if (empty($conversations)): ?>
        <div class="text-center text-muted py-4">
            <i class="bi bi-chat-square-text fs-1 d-block mb-3"></i>
            <p>Nemate poruka. Pošaljite prvu poruku bibliotekaru!</p>
        </div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($conversations as $msg): ?>
                <a href="<?= APP_URL ?>/chat/thread?id=<?= $msg->id ?>" class="list-group-item list-group-item-action">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <?php if ($msg->subject): ?>
                                <h6 class="mb-1"><?= htmlspecialchars($msg->subject) ?></h6>
                            <?php endif; ?>
                            <p class="mb-1 text-muted"><?= htmlspecialchars(mb_substr($msg->message, 0, 100)) ?>...</p>
                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>
                                <?= htmlspecialchars($msg->sender_name . ' ' . $msg->sender_lastname) ?>
                            </small>
                        </div>
                        <div class="text-end">
                            <small class="text-muted"><?= date('d.m.Y H:i', strtotime($msg->created_at)) ?></small>
                            <?php if (!$msg->is_read && $msg->receiver_id === \App\Core\Auth::id()): ?>
                                <br><span class="badge bg-danger">Novo</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

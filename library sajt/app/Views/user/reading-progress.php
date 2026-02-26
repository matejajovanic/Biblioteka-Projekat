<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-journal-text me-2 text-primary-custom"></i>Praćenje čitanja</h1>

    <!-- Add new book tracking -->
    <div class="card card-no-hover mb-4">
        <div class="card-body">
            <h5 class="mb-3"><i class="bi bi-plus-circle me-2"></i>Dodaj knjigu na listu</h5>
            <form method="POST" action="<?= APP_URL ?>/reading-progress/update" class="row g-3 align-items-end">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="col-md-3">
                    <label class="form-label">ID knjige</label>
                    <input type="number" class="form-control" name="book_id" required min="1" placeholder="Unesite ID">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Trenutna strana</label>
                    <input type="number" class="form-control" name="current_page" value="0" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="reading">Čitam</option>
                        <option value="want_to_read">Želim da čitam</option>
                        <option value="paused">Pauzirano</option>
                        <option value="completed">Završeno</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Beleške</label>
                    <input type="text" class="form-control" name="notes" placeholder="Opciono">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Dodaj</button>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($progress)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
            <h5>Lista praćenja je prazna</h5>
            <p>Dodajte knjige da biste pratili napredak čitanja.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($progress as $item): ?>
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body">
                            <div class="d-flex gap-3">
                                <?php if ($item->cover_image): ?>
                                    <img src="<?= htmlspecialchars($item->cover_image) ?>" class="rounded" style="width:60px; height:90px; object-fit:cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:60px; height:90px;">
                                        <i class="bi bi-book fs-4 text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <a href="<?= APP_URL ?>/books/show?id=<?= $item->book_id ?>" class="text-dark">
                                            <?= htmlspecialchars($item->title) ?>
                                        </a>
                                    </h6>
                                    <small class="text-muted"><?= htmlspecialchars($item->author) ?></small>

                                    <!-- Status badge -->
                                    <?php
                                    $statusMap = [
                                        'reading' => ['Čitam', 'primary'],
                                        'completed' => ['Završeno', 'success'],
                                        'paused' => ['Pauzirano', 'warning'],
                                        'want_to_read' => ['Želim da čitam', 'info'],
                                    ];
                                    $s = $statusMap[$item->status] ?? ['?', 'secondary'];
                                    ?>
                                    <span class="badge bg-<?= $s[1] ?> mt-1"><?= $s[0] ?></span>

                                    <!-- Progress bar -->
                                    <?php if ($item->total_pages > 0 && $item->status !== 'want_to_read'): ?>
                                        <?php $percent = min(100, round(($item->current_page / $item->total_pages) * 100)); ?>
                                        <div class="progress mt-2" style="height: 8px;">
                                            <div class="progress-bar bg-primary" style="width: <?= $percent ?>%"></div>
                                        </div>
                                        <small class="text-muted"><?= $item->current_page ?> / <?= $item->total_pages ?> strana (<?= $percent ?>%)</small>
                                    <?php endif; ?>

                                    <?php if ($item->notes): ?>
                                        <p class="small text-muted mt-1 mb-0"><i class="bi bi-sticky me-1"></i><?= htmlspecialchars($item->notes) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Update form -->
                            <div class="mt-3 pt-2 border-top">
                                <form method="POST" action="<?= APP_URL ?>/reading-progress/update" class="row g-2 align-items-end">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="book_id" value="<?= $item->book_id ?>">
                                    <div class="col">
                                        <input type="number" class="form-control form-control-sm" name="current_page" value="<?= $item->current_page ?>" min="0" placeholder="Strana">
                                    </div>
                                    <div class="col">
                                        <select class="form-select form-select-sm" name="status">
                                            <option value="reading" <?= $item->status === 'reading' ? 'selected' : '' ?>>Čitam</option>
                                            <option value="paused" <?= $item->status === 'paused' ? 'selected' : '' ?>>Pauza</option>
                                            <option value="completed" <?= $item->status === 'completed' ? 'selected' : '' ?>>Završeno</option>
                                            <option value="want_to_read" <?= $item->status === 'want_to_read' ? 'selected' : '' ?>>Želim</option>
                                        </select>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-check-lg"></i></button>
                                    </div>
                                </form>
                                <form method="POST" action="<?= APP_URL ?>/reading-progress/delete" class="d-inline mt-1">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="book_id" value="<?= $item->book_id ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger mt-1" onclick="return confirm('Ukloniti sa liste?')">
                                        <i class="bi bi-trash me-1"></i>Ukloni
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

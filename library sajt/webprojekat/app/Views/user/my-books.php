<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-journal-bookmark me-2 text-primary-custom"></i>Moje zadužene knjige</h1>

        <?php
        $totalPenalty = 0;
        foreach ($loans as $loan) {
            $isOverdue = strtotime($loan->due_date) < time();
            if ($isOverdue) {
                $daysLate = ceil((time() - strtotime($loan->due_date)) / 86400);
                $totalPenalty += $daysLate * ($penaltyPerDay ?? 50);
            }
        }
        ?>

        <?php if ($totalPenalty > 0): ?>
            <div class="alert alert-danger mb-0 py-2 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <span>Ukupno dugovanje na osnovu kašnjenja: <strong><?= number_format($totalPenalty, 0) ?>
                        RSD</strong></span>
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($loans)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
            <h5>Nemate zaduženih knjiga</h5>
            <p>Posetite <a href="<?= APP_URL ?>/books">katalog knjiga</a> i pronađite nešto za čitanje!</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($loans as $loan): ?>
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body">
                            <div class="d-flex gap-3">
                                <?php if ($loan->cover_image): ?>
                                    <img src="<?= htmlspecialchars($loan->cover_image) ?>" class="rounded"
                                        style="width:70px; height:105px; object-fit:cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="width:70px; height:105px;">
                                        <i class="bi bi-book fs-4 text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <a href="<?= APP_URL ?>/books/show?id=<?= $loan->book_id ?>" class="text-dark">
                                            <?= htmlspecialchars($loan->book_title) ?>
                                        </a>
                                    </h6>
                                    <small class="text-muted d-block mb-2"><?= htmlspecialchars($loan->book_author) ?></small>

                                    <div class="mb-3">
                                        <small class="text-muted d-block">
                                            <i class="bi bi-calendar-event me-1"></i>Zaduženo:
                                            <?= date('d.m.Y', strtotime($loan->loan_date)) ?>
                                        </small>
                                        <?php
                                        $isOverdue = strtotime($loan->due_date) < time();
                                        $daysDiff = ceil((strtotime($loan->due_date) - time()) / 86400);
                                        $currentPenalty = 0;
                                        if ($isOverdue) {
                                            $daysLate = abs($daysDiff);
                                            $currentPenalty = $daysLate * ($penaltyPerDay ?? 50);
                                        }
                                        ?>
                                        <small
                                            class="<?= $isOverdue ? 'text-danger fw-bold' : ($daysDiff <= 3 ? 'text-warning' : 'text-success') ?>">
                                            <i class="bi bi-clock me-1"></i>
                                            Rok: <?= date('d.m.Y', strtotime($loan->due_date)) ?>
                                            <?php if ($isOverdue): ?>
                                                (Kasni <?= abs($daysDiff) ?> dana!)
                                            <?php else: ?>
                                                (Još <?= $daysDiff ?> dana)
                                            <?php endif; ?>
                                        </small>

                                        <?php if ($isOverdue): ?>
                                            <div class="mt-1">
                                                <span class="badge bg-danger">Trenutni penal:
                                                    <?= number_format($currentPenalty, 0) ?> RSD</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <form action="<?= APP_URL ?>/user/return-book" method="POST"
                                        onsubmit="return confirm('Da li ste sigurni da želite da vratite ovu knjigu?');">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <input type="hidden" name="loan_id" value="<?= $loan->id ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-arrow-return-left me-1"></i>Vrati knjigu
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-journal-bookmark me-2 text-primary-custom"></i>Moje zadužene knjige</h1>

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
                                    <img src="<?= htmlspecialchars($loan->cover_image) ?>" class="rounded" style="width:60px; height:90px; object-fit:cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:60px; height:90px;">
                                        <i class="bi bi-book fs-4 text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <a href="<?= APP_URL ?>/books/show?id=<?= $loan->book_id ?>" class="text-dark">
                                            <?= htmlspecialchars($loan->book_title) ?>
                                        </a>
                                    </h6>
                                    <small class="text-muted"><?= htmlspecialchars($loan->book_author) ?></small>

                                    <div class="mt-2">
                                        <small>
                                            <i class="bi bi-calendar-event me-1"></i>Zaduženo: <?= date('d.m.Y', strtotime($loan->loan_date)) ?>
                                        </small><br>
                                        <?php
                                        $isOverdue = strtotime($loan->due_date) < time();
                                        $daysLeft = ceil((strtotime($loan->due_date) - time()) / 86400);
                                        ?>
                                        <small class="<?= $isOverdue ? 'text-danger fw-bold' : ($daysLeft <= 3 ? 'text-warning' : 'text-success') ?>">
                                            <i class="bi bi-clock me-1"></i>
                                            Rok: <?= date('d.m.Y', strtotime($loan->due_date)) ?>
                                            <?php if ($isOverdue): ?>
                                                (Kasni <?= abs($daysLeft) ?> dana!)
                                            <?php else: ?>
                                                (Još <?= $daysLeft ?> dana)
                                            <?php endif; ?>
                                        </small>
                                    </div>

                                    <?php if ($loan->status === 'overdue'): ?>
                                        <span class="badge bg-danger mt-2">Zakasnelo</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-journal-arrow-up me-2"></i>Zaduživanja</h1>

            <!-- Issue New Loan -->
            <div class="card card-no-hover mb-4">
                <div class="card-body">
                    <h5 class="mb-3"><i class="bi bi-plus-circle me-2"></i>Zaduži novu knjigu</h5>
                    <form method="POST" action="<?= APP_URL ?>/librarian/loans/issue" class="row g-3 align-items-end">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div class="col-md-4">
                            <label class="form-label">ID korisnika</label>
                            <input type="number" class="form-control" name="user_id" required placeholder="Unesite ID korisnika" min="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ID knjige</label>
                            <input type="number" class="form-control" name="book_id" required placeholder="Unesite ID knjige" min="1">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Zadužiti ovu knjigu?')">
                                <i class="bi bi-journal-plus me-1"></i>Zaduži
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Active Loans -->
            <h5 class="mb-3">Aktivna zaduženja (<?= $total ?>)</h5>
            <?php if (empty($loans)): ?>
                <p class="text-muted">Nema aktivnih zaduženja.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Korisnik</th>
                                <th>Knjiga</th>
                                <th>Zaduženo</th>
                                <th>Rok</th>
                                <th>Status</th>
                                <th>Akcija</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                                <?php $isOverdue = strtotime($loan->due_date) < time(); ?>
                                <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">
                                    <td><?= $loan->id ?></td>
                                    <td>
                                        <?= htmlspecialchars($loan->first_name . ' ' . $loan->last_name) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($loan->email) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($loan->book_title) ?></td>
                                    <td><?= date('d.m.Y', strtotime($loan->loan_date)) ?></td>
                                    <td>
                                        <?= date('d.m.Y', strtotime($loan->due_date)) ?>
                                        <?php if ($isOverdue): ?>
                                            <br><small class="text-danger fw-bold">Kasni <?= ceil((time() - strtotime($loan->due_date)) / 86400) ?> dana</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $isOverdue ? 'danger' : 'primary' ?>">
                                            <?= $isOverdue ? 'Zakasnelo' : 'Aktivno' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" action="<?= APP_URL ?>/librarian/loans/return" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <input type="hidden" name="loan_id" value="<?= $loan->id ?>">
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Potvrditi vraćanje knjige?')">
                                                <i class="bi bi-check-lg me-1"></i>Vrati
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php include VIEWS_PATH . '/partials/pagination.php'; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

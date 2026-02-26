<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-clock-history me-2 text-primary-custom"></i>Istorija zaduživanja</h1>

    <?php if (empty($loans)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-clock fs-1 d-block mb-3"></i>
            <h5>Nema istorije zaduživanja</h5>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Knjiga</th>
                        <th>Datum zaduženja</th>
                        <th>Rok za vraćanje</th>
                        <th>Datum vraćanja</th>
                        <th>Status</th>
                        <th>Kazna</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($loans as $loan): ?>
                        <tr>
                            <td>
                                <a href="<?= APP_URL ?>/books/show?id=<?= $loan->book_id ?>">
                                    <strong><?= htmlspecialchars($loan->book_title) ?></strong>
                                </a><br>
                                <small class="text-muted"><?= htmlspecialchars($loan->book_author) ?></small>
                            </td>
                            <td><?= date('d.m.Y', strtotime($loan->loan_date)) ?></td>
                            <td><?= date('d.m.Y', strtotime($loan->due_date)) ?></td>
                            <td><?= $loan->return_date ? date('d.m.Y', strtotime($loan->return_date)) : '-' ?></td>
                            <td>
                                <?php
                                $statusMap = [
                                    'active' => ['Aktivno', 'primary'],
                                    'returned' => ['Vraćeno', 'success'],
                                    'overdue' => ['Zakasnelo', 'danger'],
                                    'lost' => ['Izgubljeno', 'dark'],
                                ];
                                $s = $statusMap[$loan->status] ?? ['Nepoznato', 'secondary'];
                                ?>
                                <span class="badge bg-<?= $s[1] ?>"><?= $s[0] ?></span>
                            </td>
                            <td>
                                <?php if ($loan->penalty_amount > 0): ?>
                                    <span class="text-danger fw-bold"><?= number_format($loan->penalty_amount, 0) ?> RSD</span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php include VIEWS_PATH . '/partials/pagination.php'; ?>
    <?php endif; ?>
</div>

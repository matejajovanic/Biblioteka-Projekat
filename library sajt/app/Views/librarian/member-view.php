<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <a href="<?= APP_URL ?>/librarian/members" class="text-muted mb-3 d-inline-block"><i class="bi bi-arrow-left me-1"></i>Nazad</a>
            <h1 class="mb-4"><i class="bi bi-person me-2"></i><?= htmlspecialchars($member->first_name . ' ' . $member->last_name) ?></h1>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body">
                            <h5>Informacije</h5>
                            <ul class="list-unstyled mt-3">
                                <li class="mb-2"><i class="bi bi-envelope me-2 text-primary-custom"></i><?= htmlspecialchars($member->email) ?></li>
                                <li class="mb-2"><i class="bi bi-telephone me-2 text-primary-custom"></i><?= htmlspecialchars($member->phone ?? 'Nije unet') ?></li>
                                <li class="mb-2"><i class="bi bi-geo-alt me-2 text-primary-custom"></i><?= htmlspecialchars($member->address ?? 'Nije uneta') ?></li>
                                <li class="mb-2"><i class="bi bi-calendar me-2 text-primary-custom"></i>Registrovan: <?= date('d.m.Y', strtotime($member->created_at)) ?></li>
                                <li class="mb-2">
                                    <i class="bi bi-circle-fill me-2 <?= $member->is_blocked ? 'text-danger' : 'text-success' ?>"></i>
                                    Status: <?= $member->is_blocked ? 'Blokiran (' . htmlspecialchars($member->block_reason ?? '') . ')' : 'Aktivan' ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body">
                            <h5>Aktivna zaduženja (<?= count($activeLoans) ?>)</h5>
                            <?php if (empty($activeLoans)): ?>
                                <p class="text-muted mt-3">Nema aktivnih zaduženja.</p>
                            <?php else: ?>
                                <ul class="list-group list-group-flush mt-3">
                                    <?php foreach ($activeLoans as $loan): ?>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span><?= htmlspecialchars($loan->book_title) ?></span>
                                            <small class="<?= strtotime($loan->due_date) < time() ? 'text-danger fw-bold' : 'text-muted' ?>">
                                                <?= date('d.m.Y', strtotime($loan->due_date)) ?>
                                            </small>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History -->
            <h5 class="mt-4 mb-3">Istorija zaduživanja</h5>
            <?php if (empty($history)): ?>
                <p class="text-muted">Nema istorije.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Knjiga</th>
                                <th>Zaduženo</th>
                                <th>Vraćeno</th>
                                <th>Status</th>
                                <th>Kazna</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $h): ?>
                                <tr>
                                    <td><?= htmlspecialchars($h->book_title) ?></td>
                                    <td><?= date('d.m.Y', strtotime($h->loan_date)) ?></td>
                                    <td><?= $h->return_date ? date('d.m.Y', strtotime($h->return_date)) : '-' ?></td>
                                    <td>
                                        <?php
                                        $statusMap = ['active'=>['Aktivno','primary'], 'returned'=>['Vraćeno','success'], 'overdue'=>['Zakasnelo','danger'], 'lost'=>['Izgubljeno','dark']];
                                        $s = $statusMap[$h->status] ?? ['?','secondary'];
                                        ?>
                                        <span class="badge bg-<?= $s[1] ?>"><?= $s[0] ?></span>
                                    </td>
                                    <td><?= $h->penalty_amount > 0 ? number_format($h->penalty_amount, 0) . ' RSD' : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

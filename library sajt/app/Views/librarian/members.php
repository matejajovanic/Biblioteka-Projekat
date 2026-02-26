<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-people me-2"></i>Članovi biblioteke</h1>

            <!-- Search -->
            <form method="GET" action="<?= APP_URL ?>/librarian/members" class="mb-4">
                <div class="input-group">
                    <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Pretraži članove...">
                    <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <p class="text-muted mb-3">Ukupno: <strong><?= $total ?></strong> članova</p>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ime i prezime</th>
                            <th>Email</th>
                            <th>Registrovan</th>
                            <th>Status</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $member): ?>
                            <tr>
                                <td><?= $member->id ?></td>
                                <td><?= htmlspecialchars($member->first_name . ' ' . $member->last_name) ?></td>
                                <td><?= htmlspecialchars($member->email) ?></td>
                                <td><?= date('d.m.Y', strtotime($member->created_at)) ?></td>
                                <td>
                                    <?php if ($member->is_blocked): ?>
                                        <span class="badge bg-danger">Blokiran</span>
                                    <?php elseif ($member->is_active): ?>
                                        <span class="badge bg-success">Aktivan</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Neaktivan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= APP_URL ?>/librarian/members/view?id=<?= $member->id ?>" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if ($member->is_blocked): ?>
                                        <form method="POST" action="<?= APP_URL ?>/librarian/members/unblock" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <input type="hidden" name="user_id" value="<?= $member->id ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-unlock"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#blockModal<?= $member->id ?>">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                        <!-- Block Modal -->
                                        <div class="modal fade" id="blockModal<?= $member->id ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST" action="<?= APP_URL ?>/librarian/members/block">
                                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                        <input type="hidden" name="user_id" value="<?= $member->id ?>">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Blokiraj korisnika</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Da li ste sigurni da želite da blokirate korisnika <strong><?= htmlspecialchars($member->first_name . ' ' . $member->last_name) ?></strong>?</p>
                                                            <div class="mb-3">
                                                                <label class="form-label">Razlog blokiranja</label>
                                                                <textarea class="form-control" name="reason" rows="2" required placeholder="Unesite razlog..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Otkaži</button>
                                                            <button type="submit" class="btn btn-danger">Blokiraj</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php include VIEWS_PATH . '/partials/pagination.php'; ?>
        </div>
    </div>
</div>

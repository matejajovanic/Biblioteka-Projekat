<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-bookmark-star me-2"></i>Rezervacije</h1>

            <?php if (empty($reservations)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bookmark-x fs-1 d-block mb-3"></i>
                    <h5>Nema aktivnih rezervacija</h5>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Korisnik</th>
                                <th>Knjiga</th>
                                <th>Datum</th>
                                <th>Rok</th>
                                <th>Status</th>
                                <th>Akcije</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $res): ?>
                                <tr>
                                    <td><?= $res->id ?></td>
                                    <td>
                                        <?= htmlspecialchars($res->first_name . ' ' . $res->last_name) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($res->email) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($res->book_title) ?></td>
                                    <td><?= date('d.m.Y H:i', strtotime($res->reserved_at)) ?></td>
                                    <td><?= $res->expires_at ? date('d.m.Y', strtotime($res->expires_at)) : '-' ?></td>
                                    <td>
                                        <?php
                                        $badge = $res->status === 'confirmed' ? 'success' : 'warning';
                                        $label = $res->status === 'confirmed' ? 'Potvrđena' : 'Na čekanju';
                                        ?>
                                        <span class="badge bg-<?= $badge ?>"><?= $label ?></span>
                                    </td>
                                    <td>
                                        <?php if ($res->status === 'pending'): ?>
                                            <form method="POST" action="<?= APP_URL ?>/librarian/reservations/confirm" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                <input type="hidden" name="reservation_id" value="<?= $res->id ?>">
                                                <button type="submit" class="btn btn-sm btn-success me-1">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" action="<?= APP_URL ?>/librarian/reservations/cancel" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <input type="hidden" name="reservation_id" value="<?= $res->id ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Otkazati rezervaciju?')">
                                                <i class="bi bi-x-lg"></i>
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

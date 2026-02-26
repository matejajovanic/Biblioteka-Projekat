<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-bookmark-star me-2 text-primary-custom"></i>Moje rezervacije</h1>

    <?php if (empty($reservations)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-bookmark-x fs-1 d-block mb-3"></i>
            <h5>Nemate aktivnih rezervacija</h5>
            <p>Posetite <a href="<?= APP_URL ?>/books">katalog knjiga</a> da biste rezervisali knjigu.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Knjiga</th>
                        <th>Datum rezervacije</th>
                        <th>Rok</th>
                        <th>Status</th>
                        <th>Akcija</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $res): ?>
                        <tr>
                            <td>
                                <a href="<?= APP_URL ?>/books/show?id=<?= $res->book_id ?>">
                                    <strong><?= htmlspecialchars($res->book_title) ?></strong>
                                </a><br>
                                <small class="text-muted"><?= htmlspecialchars($res->book_author) ?></small>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($res->reserved_at)) ?></td>
                            <td><?= $res->expires_at ? date('d.m.Y', strtotime($res->expires_at)) : '-' ?></td>
                            <td>
                                <?php
                                $statusMap = [
                                    'pending' => ['Na čekanju', 'warning'],
                                    'confirmed' => ['Potvrđena', 'success'],
                                ];
                                $s = $statusMap[$res->status] ?? ['Nepoznato', 'secondary'];
                                ?>
                                <span class="badge bg-<?= $s[1] ?>"><?= $s[0] ?></span>
                            </td>
                            <td>
                                <form method="POST" action="<?= APP_URL ?>/books/cancel-reservation" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="reservation_id" value="<?= $res->id ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Otkazati rezervaciju?')">
                                        <i class="bi bi-x-circle me-1"></i>Otkaži
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

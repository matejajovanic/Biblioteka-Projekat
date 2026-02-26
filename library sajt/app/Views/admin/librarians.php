<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/admin-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0"><i class="bi bi-person-badge me-2"></i>Bibliotekari</h1>
                <a href="<?= APP_URL ?>/admin/librarians/add" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Dodaj bibliotekara
                </a>
            </div>

            <?php if (empty($librarians)): ?>
                <p class="text-muted">Nema registrovanih bibliotekara.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ime i prezime</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Kreiran</th>
                                <th>Akcija</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($librarians as $lib): ?>
                                <tr>
                                    <td><?= $lib->id ?></td>
                                    <td><?= htmlspecialchars($lib->first_name . ' ' . $lib->last_name) ?></td>
                                    <td><?= htmlspecialchars($lib->email) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $lib->is_active ? 'success' : 'danger' ?>">
                                            <?= $lib->is_active ? 'Aktivan' : 'Neaktivan' ?>
                                        </span>
                                    </td>
                                    <td><?= date('d.m.Y', strtotime($lib->created_at)) ?></td>
                                    <td>
                                        <?php if ($lib->is_active): ?>
                                            <form method="POST" action="<?= APP_URL ?>/admin/librarians/deactivate" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                <input type="hidden" name="user_id" value="<?= $lib->id ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Deaktivirati bibliotekara?')">
                                                    <i class="bi bi-x-circle me-1"></i>Deaktiviraj
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <form method="POST" action="<?= APP_URL ?>/admin/librarians/activate" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                <input type="hidden" name="user_id" value="<?= $lib->id ?>">
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-check-circle me-1"></i>Aktiviraj
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

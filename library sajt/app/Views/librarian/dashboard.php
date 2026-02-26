<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-speedometer2 me-2"></i>Kontrolna tabla</h1>

            <div class="row g-4 mb-4">
                <div class="col-md-4 col-6">
                    <div class="stat-card stat-card-green">
                        <div class="stat-icon text-success"><i class="bi bi-book"></i></div>
                        <div class="stat-number"><?= $totalBooks ?></div>
                        <div class="stat-label">Ukupno knjiga</div>
                    </div>
                </div>
                <div class="col-md-4 col-6">
                    <div class="stat-card stat-card-blue">
                        <div class="stat-icon text-info"><i class="bi bi-journal-arrow-up"></i></div>
                        <div class="stat-number"><?= $activeLoans ?></div>
                        <div class="stat-label">Aktivna zaduženja</div>
                    </div>
                </div>
                <div class="col-md-4 col-6">
                    <div class="stat-card stat-card-red">
                        <div class="stat-icon text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                        <div class="stat-number"><?= $overdueLoans ?></div>
                        <div class="stat-label">Zakasnela</div>
                    </div>
                </div>
                <div class="col-md-6 col-6">
                    <div class="stat-card stat-card-yellow">
                        <div class="stat-icon text-warning"><i class="bi bi-bookmark-star"></i></div>
                        <div class="stat-number"><?= $pendingReservations ?></div>
                        <div class="stat-label">Rezervacije na čekanju</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-card stat-card-purple">
                        <div class="stat-icon" style="color: #7c3aed;"><i class="bi bi-people"></i></div>
                        <div class="stat-number"><?= $totalMembers ?></div>
                        <div class="stat-label">Ukupno članova</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <h5 class="mb-3">Brze akcije</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="<?= APP_URL ?>/librarian/books/add" class="card card-no-hover text-center p-3 text-decoration-none">
                        <i class="bi bi-plus-circle fs-3 text-primary-custom"></i>
                        <span class="mt-2">Dodaj knjigu</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="<?= APP_URL ?>/librarian/books/import" class="card card-no-hover text-center p-3 text-decoration-none">
                        <i class="bi bi-cloud-download fs-3 text-primary-custom"></i>
                        <span class="mt-2">Uvezi iz Google Books</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="<?= APP_URL ?>/librarian/loans" class="card card-no-hover text-center p-3 text-decoration-none">
                        <i class="bi bi-journal-plus fs-3 text-primary-custom"></i>
                        <span class="mt-2">Zaduži knjigu</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

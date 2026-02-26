<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/admin-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-shield-lock me-2"></i>Admin kontrolna tabla</h1>

            <!-- Stats -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card stat-card-green">
                        <div class="stat-icon text-success"><i class="bi bi-book"></i></div>
                        <div class="stat-number"><?= $totalBooks ?></div>
                        <div class="stat-label">Knjiga</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card stat-card-blue">
                        <div class="stat-icon text-info"><i class="bi bi-people"></i></div>
                        <div class="stat-number"><?= $totalMembers ?></div>
                        <div class="stat-label">Članova</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card stat-card-purple">
                        <div class="stat-icon" style="color: #7c3aed;"><i class="bi bi-person-badge"></i></div>
                        <div class="stat-number"><?= $totalLibrarians ?></div>
                        <div class="stat-label">Bibliotekara</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card stat-card-yellow">
                        <div class="stat-icon text-warning"><i class="bi bi-journal-arrow-up"></i></div>
                        <div class="stat-number"><?= $totalLoans ?></div>
                        <div class="stat-label">Ukupno zaduženja</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-no-hover text-center p-3">
                        <div class="stat-icon text-primary"><i class="bi bi-journal-arrow-up"></i></div>
                        <h4><?= $activeLoans ?></h4>
                        <small class="text-muted">Aktivna zaduženja</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-no-hover text-center p-3">
                        <div class="stat-icon text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                        <h4><?= $overdueLoans ?></h4>
                        <small class="text-muted">Zakasnela</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-no-hover text-center p-3">
                        <div class="stat-icon text-warning"><i class="bi bi-bookmark-star"></i></div>
                        <h4><?= $pendingReservations ?></h4>
                        <small class="text-muted">Rezervacije na čekanju</small>
                    </div>
                </div>
            </div>

            <!-- Monthly Chart -->
            <?php if (!empty($monthlyLoans)): ?>
                <div class="card card-no-hover mt-4">
                    <div class="card-body">
                        <h5>Mesečna zaduženja (poslednjih 12 meseci)</h5>
                        <canvas id="monthlyChart" height="100"></canvas>
                    </div>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
                <script>
                new Chart(document.getElementById('monthlyChart'), {
                    type: 'bar',
                    data: {
                        labels: <?= json_encode(array_map(fn($m) => $m->month, $monthlyLoans)) ?>,
                        datasets: [{
                            label: 'Broj zaduženja',
                            data: <?= json_encode(array_map(fn($m) => $m->cnt, $monthlyLoans)) ?>,
                            backgroundColor: 'rgba(44, 95, 45, 0.6)',
                            borderColor: 'rgba(44, 95, 45, 1)',
                            borderWidth: 1,
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });
                </script>
            <?php endif; ?>
        </div>
    </div>
</div>

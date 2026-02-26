<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/admin-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-graph-up me-2"></i>Statistike</h1>

            <div class="row g-4">
                <!-- Most Borrowed Books -->
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body">
                            <h5><i class="bi bi-fire me-2 text-danger"></i>Najčitanije knjige</h5>
                            <?php if (empty($popularBooks)): ?>
                                <p class="text-muted mt-3">Nema podataka.</p>
                            <?php else: ?>
                                <ol class="mt-3">
                                    <?php foreach ($popularBooks as $book): ?>
                                        <li class="mb-2">
                                            <strong><?= htmlspecialchars($book->title) ?></strong>
                                            <small class="text-muted d-block"><?= htmlspecialchars($book->author) ?> - <?= $book->loan_count ?> zaduživanja</small>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Most Active Members -->
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body">
                            <h5><i class="bi bi-trophy me-2 text-warning"></i>Najaktivniji članovi</h5>
                            <?php if (empty($activeMembers)): ?>
                                <p class="text-muted mt-3">Nema podataka.</p>
                            <?php else: ?>
                                <ol class="mt-3">
                                    <?php foreach ($activeMembers as $member): ?>
                                        <li class="mb-2">
                                            <strong><?= htmlspecialchars($member->first_name . ' ' . $member->last_name) ?></strong>
                                            <small class="text-muted d-block"><?= htmlspecialchars($member->email) ?> - <?= $member->loan_count ?> zaduživanja</small>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Category Stats -->
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body">
                            <h5><i class="bi bi-tags me-2 text-primary-custom"></i>Knjige po kategorijama</h5>
                            <canvas id="categoryChart" height="200" class="mt-3"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Monthly Registrations -->
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body">
                            <h5><i class="bi bi-person-plus me-2 text-success"></i>Registracije po mesecima</h5>
                            <canvas id="registrationChart" height="200" class="mt-3"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Category chart
<?php if (!empty($categoryStats)): ?>
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_map(fn($c) => $c->name, $categoryStats)) ?>,
        datasets: [{
            data: <?= json_encode(array_map(fn($c) => $c->book_count, $categoryStats)) ?>,
            backgroundColor: ['#2c5f2d','#97bc62','#d4a84b','#3a7d44','#e67e22','#3498db','#9b59b6','#e74c3c','#1abc9c','#34495e','#f39c12','#2ecc71','#e91e63','#00bcd4','#795548']
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } } }
});
<?php endif; ?>

// Registration chart
<?php if (!empty($monthlyRegistrations)): ?>
new Chart(document.getElementById('registrationChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_map(fn($m) => $m->month, $monthlyRegistrations)) ?>,
        datasets: [{
            label: 'Registracije',
            data: <?= json_encode(array_map(fn($m) => $m->cnt, $monthlyRegistrations)) ?>,
            borderColor: '#2c5f2d',
            backgroundColor: 'rgba(44, 95, 45, 0.1)',
            fill: true,
            tension: 0.4,
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
<?php endif; ?>
</script>

<?php
$reading = array_filter($progress, fn($p) => $p->status === 'reading');
$completed = array_filter($progress, fn($p) => $p->status === 'completed');
$wantToRead = array_filter($progress, fn($p) => $p->status === 'want_to_read');
$paused = array_filter($progress, fn($p) => $p->status === 'paused');
$totalBooks = count($progress);

// Priprema podataka za grafikone
$monthlyLabels = [];
$monthlyBooks = [];
$monthlyPages = [];
$months = ['Jan','Feb','Mar','Apr','Maj','Jun','Jul','Avg','Sep','Okt','Nov','Dec'];
foreach ($monthlyStats as $m) {
    $parts = explode('-', $m->month);
    $monthlyLabels[] = $months[(int)$parts[1] - 1] . " '" . substr($parts[0], 2);
    $monthlyBooks[] = (int)$m->books_read;
    $monthlyPages[] = (int)$m->pages_read;
}

$catLabels = [];
$catData = [];
$catColors = ['#2c5f2d','#4a8c5c','#6db88a','#a8d5ba','#ffc107','#ff9a56','#ff6b35','#dc3545','#6f42c1','#0dcaf0'];
foreach ($categoryStats as $c) {
    $catLabels[] = $c->category_name ?: 'Bez kategorije';
    $catData[] = (int)$c->count;
}
?>

<div class="container my-5">
    <h1 class="mb-2"><i class="bi bi-journal-text me-2 text-primary-custom"></i>Moje citanje</h1>
    <p class="text-muted mb-4">Pratite napredak i statistiku citanja</p>

    <!-- Day Streak Banner -->
    <?php if ($streak > 0): ?>
    <div class="card card-no-hover mb-4 border-0" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 100%);">
        <div class="card-body py-3">
            <div class="d-flex align-items-center justify-content-between text-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="fs-1">&#x1F525;</div>
                    <div>
                        <h4 class="mb-0 fw-bold"><?= $streak ?> <?= $streak == 1 ? 'dan' : 'dana' ?> zaredom!</h4>
                        <small class="opacity-75">Nastavite da citate svaki dan</small>
                    </div>
                </div>
                <div class="text-end d-none d-md-block">
                    <div class="d-flex gap-1">
                        <?php for ($d = 6; $d >= 0; $d--): ?>
                            <?php $dayActive = $d < $streak; ?>
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:32px; height:32px; background: <?= $dayActive ? 'rgba(255,255,255,0.9)' : 'rgba(255,255,255,0.2)' ?>;">
                                <?= $dayActive ? '<span style="font-size:14px;">&#x1F525;</span>' : '<span style="font-size:12px; color: rgba(255,255,255,0.5);">&#x25CB;</span>' ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <small class="opacity-75 d-block mt-1">Poslednjih 7 dana</small>
                </div>
            </div>
        </div>
    </div>
    <?php elseif ($totalBooks > 0): ?>
    <div class="card card-no-hover mb-4 border-0 bg-light">
        <div class="card-body py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="fs-2 text-muted">&#x1F525;</div>
                <div>
                    <h6 class="mb-0 text-muted">Nema aktivnog streak-a</h6>
                    <small class="text-muted">Azurirajte napredak danas da zapocnete novi streak!</small>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Stats kartice -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="card card-no-hover text-center h-100">
                <div class="card-body py-3">
                    <div class="fs-2 fw-bold text-primary"><?= $stats->reading ?? 0 ?></div>
                    <small class="text-muted"><i class="bi bi-book me-1"></i>Citam</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card card-no-hover text-center h-100">
                <div class="card-body py-3">
                    <div class="fs-2 fw-bold text-success"><?= $stats->completed ?? 0 ?></div>
                    <small class="text-muted"><i class="bi bi-check-circle me-1"></i>Zavrseno</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card card-no-hover text-center h-100">
                <div class="card-body py-3">
                    <div class="fs-2 fw-bold text-info"><?= $stats->want_to_read ?? 0 ?></div>
                    <small class="text-muted"><i class="bi bi-bookmark me-1"></i>Lista zelja</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card card-no-hover text-center h-100">
                <div class="card-body py-3">
                    <div class="fs-2 fw-bold text-warning"><?= number_format($stats->total_pages_read ?? 0) ?></div>
                    <small class="text-muted"><i class="bi bi-file-text me-1"></i>Stranica</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card card-no-hover text-center h-100" style="background: linear-gradient(135deg, #fff3e0, #ffe0b2);">
                <div class="card-body py-3">
                    <div class="fs-2 fw-bold" style="color: #e65100;"><?= $streak ?></div>
                    <small class="text-muted">&#x1F525; Streak</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafikoni -->
    <?php if (!empty($monthlyStats) || !empty($categoryStats)): ?>
    <div class="row g-4 mb-4">
        <?php if (!empty($monthlyStats)): ?>
        <div class="col-lg-8">
            <div class="card card-no-hover h-100">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Mesecna aktivnost</h6>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="220"></canvas>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($categoryStats)): ?>
        <div class="col-lg-4">
            <div class="card card-no-hover h-100">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Po kategorijama</h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="categoryChart" height="220"></canvas>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($monthlyStats)): ?>
    <div class="card card-no-hover mb-4">
        <div class="card-header bg-transparent">
            <h6 class="mb-0"><i class="bi bi-journal-text me-2"></i>Stranice po mesecu</h6>
        </div>
        <div class="card-body">
            <canvas id="pagesChart" height="150"></canvas>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Dodaj novu knjigu -->
    <div class="card card-no-hover mb-4">
        <div class="card-body">
            <h6 class="mb-3"><i class="bi bi-plus-circle me-2 text-primary"></i>Dodaj knjigu na listu</h6>
            <form method="POST" action="<?= APP_URL ?>/reading-progress/update">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Pretraga knjige</label>
                        <input type="text" class="form-control" id="rpBookSearch" placeholder="Naziv ili autor..." autocomplete="off">
                        <input type="hidden" name="book_id" id="rpBookId">
                        <input type="hidden" name="total_pages" id="rpTotalPages" value="0">
                        <div class="position-relative">
                            <div class="list-group position-absolute w-100 shadow-lg" id="rpSearchList" style="display:none; z-index:100; max-height:200px; overflow-y:auto;"></div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">Trenutna strana</label>
                        <input type="number" class="form-control" name="current_page" value="0" min="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Status</label>
                        <select class="form-select" name="status">
                            <option value="reading">Citam</option>
                            <option value="want_to_read">Zelim da citam</option>
                            <option value="paused">Pauzirano</option>
                            <option value="completed">Zavrseno</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Dodaj</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($progress)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
            <h5>Lista pracenja je prazna</h5>
            <p>Dodajte knjige da biste pratili napredak citanja.</p>
            <a href="<?= APP_URL ?>/books" class="btn btn-outline-primary mt-2"><i class="bi bi-book me-1"></i>Pregledaj katalog</a>
        </div>
    <?php else: ?>

        <!-- Filter tabs -->
        <ul class="nav nav-pills mb-4 gap-2" id="progressTabs">
            <li class="nav-item"><a class="nav-link active px-3" href="#" data-filter="all">Sve <span class="badge bg-dark ms-1"><?= $totalBooks ?></span></a></li>
            <li class="nav-item"><a class="nav-link px-3" href="#" data-filter="reading"><i class="bi bi-book me-1"></i>Citam <span class="badge bg-primary ms-1"><?= count($reading) ?></span></a></li>
            <li class="nav-item"><a class="nav-link px-3" href="#" data-filter="completed"><i class="bi bi-check-circle me-1"></i>Zavrseno <span class="badge bg-success ms-1"><?= count($completed) ?></span></a></li>
            <li class="nav-item"><a class="nav-link px-3" href="#" data-filter="want_to_read"><i class="bi bi-bookmark me-1"></i>Zelim <span class="badge bg-info ms-1"><?= count($wantToRead) ?></span></a></li>
            <?php if (count($paused) > 0): ?>
            <li class="nav-item"><a class="nav-link px-3" href="#" data-filter="paused"><i class="bi bi-pause-circle me-1"></i>Pauza <span class="badge bg-warning text-dark ms-1"><?= count($paused) ?></span></a></li>
            <?php endif; ?>
        </ul>

        <!-- Lista knjiga -->
        <div class="row g-4" id="progressList">
            <?php foreach ($progress as $item): ?>
                <?php
                $statusMap = [
                    'reading' => ['Citam', 'primary', 'bi-book'],
                    'completed' => ['Zavrseno', 'success', 'bi-check-circle-fill'],
                    'paused' => ['Pauzirano', 'warning', 'bi-pause-circle'],
                    'want_to_read' => ['Zelim da citam', 'info', 'bi-bookmark-heart'],
                ];
                $s = $statusMap[$item->status] ?? ['?', 'secondary', 'bi-question'];
                $percent = ($item->total_pages > 0 && $item->status !== 'want_to_read')
                    ? min(100, round(($item->current_page / $item->total_pages) * 100))
                    : 0;
                $progressColor = $item->status === 'completed' ? 'bg-success' : ($percent > 70 ? 'bg-primary' : ($percent > 30 ? 'bg-info' : 'bg-secondary'));
                ?>
                <div class="col-lg-6 progress-item" data-status="<?= $item->status ?>">
                    <div class="card card-no-hover h-100 <?= $item->status === 'reading' ? 'border-start border-4 border-primary' : ($item->status === 'completed' ? 'border-start border-4 border-success' : '') ?>">
                        <div class="card-body">
                            <div class="d-flex gap-3">
                                <?php if ($item->cover_image): ?>
                                    <a href="<?= APP_URL ?>/books/show?id=<?= $item->book_id ?>">
                                        <img src="<?= htmlspecialchars($item->cover_image) ?>" class="rounded shadow-sm" style="width:70px; height:105px; object-fit:cover;">
                                    </a>
                                <?php else: ?>
                                    <a href="<?= APP_URL ?>/books/show?id=<?= $item->book_id ?>" class="bg-light rounded d-flex align-items-center justify-content-center" style="width:70px; height:105px; min-width:70px;">
                                        <i class="bi bi-book fs-3 text-muted"></i>
                                    </a>
                                <?php endif; ?>

                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">
                                                <a href="<?= APP_URL ?>/books/show?id=<?= $item->book_id ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($item->title) ?></a>
                                            </h6>
                                            <small class="text-muted d-block mb-2"><?= htmlspecialchars($item->author) ?></small>
                                        </div>
                                        <span class="badge bg-<?= $s[1] ?> <?= $item->status === 'paused' ? 'text-dark' : '' ?>">
                                            <i class="bi <?= $s[2] ?> me-1"></i><?= $s[0] ?>
                                        </span>
                                    </div>

                                    <?php if ($item->total_pages > 0 && $item->status !== 'want_to_read'): ?>
                                        <div class="mb-2">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">Napredak</small>
                                                <small class="fw-bold <?= $percent === 100 ? 'text-success' : 'text-primary' ?>"><?= $percent ?>%</small>
                                            </div>
                                            <div class="progress" style="height: 10px; border-radius: 5px;">
                                                <div class="progress-bar <?= $progressColor ?> progress-bar-striped <?= $item->status === 'reading' ? 'progress-bar-animated' : '' ?>"
                                                     style="width: <?= $percent ?>%; border-radius: 5px;"></div>
                                            </div>
                                            <div class="d-flex justify-content-between mt-1">
                                                <small class="text-muted"><?= $item->current_page ?> / <?= $item->total_pages ?> str.</small>
                                            </div>
                                        </div>
                                    <?php elseif ($item->status === 'want_to_read'): ?>
                                        <small class="text-info"><i class="bi bi-info-circle me-1"></i>Na listi za citanje</small>
                                    <?php endif; ?>

                                    <?php if ($item->notes): ?>
                                        <div class="bg-light rounded px-2 py-1 mt-1">
                                            <small class="text-muted"><i class="bi bi-sticky me-1"></i><?= htmlspecialchars($item->notes) ?></small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mt-3 pt-2 border-top">
                                <form method="POST" action="<?= APP_URL ?>/reading-progress/update" class="d-flex gap-2 align-items-end flex-wrap">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="book_id" value="<?= $item->book_id ?>">
                                    <input type="hidden" name="total_pages" value="<?= $item->total_pages ?>">
                                    <div style="flex: 1; min-width: 80px;">
                                        <label class="form-label small text-muted mb-0">Strana</label>
                                        <input type="number" class="form-control form-control-sm" name="current_page" value="<?= $item->current_page ?>" min="0" max="<?= $item->total_pages ?>">
                                    </div>
                                    <div style="flex: 1; min-width: 100px;">
                                        <label class="form-label small text-muted mb-0">Status</label>
                                        <select class="form-select form-select-sm" name="status">
                                            <option value="reading" <?= $item->status === 'reading' ? 'selected' : '' ?>>Citam</option>
                                            <option value="paused" <?= $item->status === 'paused' ? 'selected' : '' ?>>Pauza</option>
                                            <option value="completed" <?= $item->status === 'completed' ? 'selected' : '' ?>>Zavrseno</option>
                                            <option value="want_to_read" <?= $item->status === 'want_to_read' ? 'selected' : '' ?>>Zelim</option>
                                        </select>
                                    </div>
                                    <div style="flex: 1; min-width: 100px;">
                                        <label class="form-label small text-muted mb-0">Beleska</label>
                                        <input type="text" class="form-control form-control-sm" name="notes" value="<?= htmlspecialchars($item->notes ?? '') ?>" placeholder="Opciono...">
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary" title="Azuriraj"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <form method="POST" action="<?= APP_URL ?>/reading-progress/delete" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="book_id" value="<?= $item->book_id ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger mt-2" onclick="return confirm('Ukloniti sa liste?')">
                                        <i class="bi bi-trash me-1"></i>Ukloni
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Filter tabs
document.querySelectorAll('#progressTabs a').forEach(tab => {
    tab.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('#progressTabs a').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('.progress-item').forEach(item => {
            item.style.display = (filter === 'all' || item.dataset.status === filter) ? '' : 'none';
        });
    });
});

// Book search autocomplete
let rpTimeout;
const rpInput = document.getElementById('rpBookSearch');
const rpList = document.getElementById('rpSearchList');
const rpIdField = document.getElementById('rpBookId');
const rpPagesField = document.getElementById('rpTotalPages');

if (rpInput) {
    rpInput.addEventListener('input', function() {
        clearTimeout(rpTimeout);
        const q = this.value.trim();
        if (q.length < 2) { rpList.style.display = 'none'; return; }
        rpTimeout = setTimeout(() => {
            fetch('<?= APP_URL ?>/api/books/search?q=' + encodeURIComponent(q))
                .then(r => r.json())
                .then(data => {
                    if (!data.books || data.books.length === 0) {
                        rpList.innerHTML = '<div class="list-group-item text-muted small">Nema rezultata</div>';
                        rpList.style.display = '';
                        return;
                    }
                    rpList.innerHTML = data.books.slice(0, 6).map(b =>
                        '<a href="#" class="list-group-item list-group-item-action py-2" data-id="' + b.id + '" data-pages="' + (b.page_count || 0) + '">' +
                        '<strong>' + escapeHtml(b.title) + '</strong><br><small class="text-muted">' + escapeHtml(b.author) + (b.page_count ? ' - ' + b.page_count + ' str.' : '') + '</small></a>'
                    ).join('');
                    rpList.style.display = '';
                    rpList.querySelectorAll('a').forEach(a => {
                        a.addEventListener('click', function(e) {
                            e.preventDefault();
                            rpIdField.value = this.dataset.id;
                            rpPagesField.value = this.dataset.pages;
                            rpInput.value = this.querySelector('strong').textContent;
                            rpList.style.display = 'none';
                        });
                    });
                });
        }, 300);
    });
    document.addEventListener('click', function(e) {
        if (!rpInput.contains(e.target) && !rpList.contains(e.target)) rpList.style.display = 'none';
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

<?php if (!empty($monthlyStats)): ?>
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($monthlyLabels) ?>,
        datasets: [{
            label: 'Knjige',
            data: <?= json_encode($monthlyBooks) ?>,
            backgroundColor: 'rgba(44, 95, 45, 0.8)',
            borderColor: '#2c5f2d',
            borderWidth: 1,
            borderRadius: 6,
            barPercentage: 0.6
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.05)' } }, x: { grid: { display: false } } }
    }
});

new Chart(document.getElementById('pagesChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($monthlyLabels) ?>,
        datasets: [{
            label: 'Stranica',
            data: <?= json_encode($monthlyPages) ?>,
            borderColor: '#ff6b35',
            backgroundColor: 'rgba(255, 107, 53, 0.1)',
            borderWidth: 3, fill: true, tension: 0.4,
            pointBackgroundColor: '#ff6b35', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 5
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }, x: { grid: { display: false } } }
    }
});
<?php endif; ?>

<?php if (!empty($categoryStats)): ?>
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($catLabels) ?>,
        datasets: [{
            data: <?= json_encode($catData) ?>,
            backgroundColor: <?= json_encode(array_slice($catColors, 0, count($catData))) ?>,
            borderWidth: 2, borderColor: '#fff'
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '60%',
        plugins: { legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true, pointStyle: 'circle', font: { size: 11 } } } }
    }
});
<?php endif; ?>
</script>

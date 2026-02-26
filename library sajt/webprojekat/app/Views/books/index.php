<?php
$filters = $filters ?? [];
$languages = $languages ?? [];
$yearRange = $yearRange ?? null;
?>
<div class="container my-5 animateUp">
    <h1 class="mb-4"><i class="bi bi-collection me-2 text-primary-custom"></i><?= htmlspecialchars($pageTitle) ?></h1>

    <!-- Search & Filter -->
    <div class="card card-no-hover mb-4 stagger-1">
        <div class="card-body">
            <form action="<?= APP_URL ?>/books/search" method="GET" id="searchForm">
                <!-- Osnovna pretraga -->
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Pretraga</label>
                        <input type="text" class="form-control" name="q"
                            value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Naslov, autor, ISBN...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kategorija</label>
                        <select class="form-select" name="category">
                            <option value="">Sve kategorije</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat->id ?>" <?= ($selectedCategory ?? 0) == $cat->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>Pretrazi
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="collapse"
                            data-bs-target="#advancedFilters" aria-expanded="false">
                            <i class="bi bi-sliders"></i>
                        </button>
                        <a href="<?= APP_URL ?>/books" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>

                <!-- Napredni filteri -->
                <div class="collapse <?= !empty(array_filter($filters)) ? 'show' : '' ?>" id="advancedFilters">
                    <hr class="my-3">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Jezik</label>
                            <select class="form-select form-select-sm" name="language">
                                <option value="">Svi jezici</option>
                                <?php foreach ($languages as $lang): ?>
                                    <option value="<?= htmlspecialchars($lang) ?>" <?= ($filters['language'] ?? '') === $lang ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($lang) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Godina od</label>
                            <input type="number" class="form-control form-control-sm" name="year_from"
                                value="<?= htmlspecialchars($filters['year_from'] ?? '') ?>"
                                placeholder="<?= $yearRange->min_year ?? '' ?>"
                                min="<?= $yearRange->min_year ?? 1800 ?>" max="<?= date('Y') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Godina do</label>
                            <input type="number" class="form-control form-control-sm" name="year_to"
                                value="<?= htmlspecialchars($filters['year_to'] ?? '') ?>"
                                placeholder="<?= $yearRange->max_year ?? '' ?>"
                                min="<?= $yearRange->min_year ?? 1800 ?>" max="<?= date('Y') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Min. ocena</label>
                            <select class="form-select form-select-sm" name="min_rating">
                                <option value="">Sve ocene</option>
                                <option value="4" <?= ($filters['min_rating'] ?? '') == '4' ? 'selected' : '' ?>>4+ zvezda
                                </option>
                                <option value="3" <?= ($filters['min_rating'] ?? '') == '3' ? 'selected' : '' ?>>3+ zvezda
                                </option>
                                <option value="2" <?= ($filters['min_rating'] ?? '') == '2' ? 'selected' : '' ?>>2+ zvezda
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Sortiranje</label>
                            <select class="form-select form-select-sm" name="sort">
                                <option value="">Podrazumevano</option>
                                <option value="title_az" <?= ($filters['sort'] ?? '') === 'title_az' ? 'selected' : '' ?>>
                                    Naslov A-Z</option>
                                <option value="title_za" <?= ($filters['sort'] ?? '') === 'title_za' ? 'selected' : '' ?>>
                                    Naslov Z-A</option>
                                <option value="newest" <?= ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>
                                    Najnovije</option>
                                <option value="oldest" <?= ($filters['sort'] ?? '') === 'oldest' ? 'selected' : '' ?>>
                                    Najstarije</option>
                                <option value="rating" <?= ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>
                                    Najbolje ocenjene</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="available_only" value="1"
                                    id="availableOnly" <?= !empty($filters['available_only']) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="availableOnly">Samo dostupne</label>
                            </div>
                        </div>
                    </div>

                    <!-- Aktivni filteri -->
                    <?php
                    $activeFilters = [];
                    if (!empty($filters['language']))
                        $activeFilters[] = 'Jezik: ' . $filters['language'];
                    if (!empty($filters['year_from']))
                        $activeFilters[] = 'Od: ' . $filters['year_from'];
                    if (!empty($filters['year_to']))
                        $activeFilters[] = 'Do: ' . $filters['year_to'];
                    if (!empty($filters['min_rating']))
                        $activeFilters[] = $filters['min_rating'] . '+ zvezda';
                    if (!empty($filters['available_only']))
                        $activeFilters[] = 'Samo dostupne';
                    if (!empty($filters['sort'])) {
                        $sortLabels = ['newest' => 'Najnovije', 'oldest' => 'Najstarije', 'title_az' => 'A-Z', 'title_za' => 'Z-A', 'rating' => 'Po oceni'];
                        $activeFilters[] = $sortLabels[$filters['sort']] ?? '';
                    }
                    ?>
                    <?php if ($activeFilters): ?>
                        <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
                            <small class="text-muted">Aktivni filteri:</small>
                            <?php foreach ($activeFilters as $af): ?>
                                <span class="badge bg-primary-custom"><?= htmlspecialchars($af) ?></span>
                            <?php endforeach; ?>
                            <a href="<?= APP_URL ?>/books" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-circle me-1"></i>Ukloni sve
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Results info -->
    <p class="text-muted mb-3">
        <?php if (isset($searchQuery) && $searchQuery): ?>
            Pronadjeno <strong><?= $total ?></strong> rezultata za "<strong><?= htmlspecialchars($searchQuery) ?></strong>"
        <?php else: ?>
            Ukupno <strong><?= $total ?></strong> knjiga u katalogu
        <?php endif; ?>
    </p>

    <!-- Books Grid -->
    <div class="row g-4 stagger-2">
        <?php if (empty($books)): ?>
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-search fs-1 d-block mb-3"></i>
                    <h5>Nema rezultata</h5>
                    <p>Pokusajte sa drugim pojmom ili promenite filtere.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($books as $book): ?>
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
                    <?php include VIEWS_PATH . '/partials/book-card.php'; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php include VIEWS_PATH . '/partials/pagination.php'; ?>
</div>
<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-collection me-2 text-primary-custom"></i><?= htmlspecialchars($pageTitle) ?></h1>

    <!-- Search & Filter -->
    <div class="card card-no-hover mb-4">
        <div class="card-body">
            <form action="<?= APP_URL ?>/books/search" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Pretraga</label>
                    <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Naslov, autor, ISBN...">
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
                        <i class="bi bi-search me-1"></i>Pretraži
                    </button>
                    <a href="<?= APP_URL ?>/books" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Results info -->
    <p class="text-muted mb-3">
        <?php if (isset($searchQuery) && $searchQuery): ?>
            Pronađeno <strong><?= $total ?></strong> rezultata za "<strong><?= htmlspecialchars($searchQuery) ?></strong>"
        <?php else: ?>
            Ukupno <strong><?= $total ?></strong> knjiga u katalogu
        <?php endif; ?>
    </p>

    <!-- Books Grid -->
    <div class="row g-4">
        <?php if (empty($books)): ?>
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-search fs-1 d-block mb-3"></i>
                    <h5>Nema rezultata</h5>
                    <p>Pokušajte sa drugim pojmom za pretragu.</p>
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

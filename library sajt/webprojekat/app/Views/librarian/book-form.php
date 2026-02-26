<?php $old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']); ?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4">
                <i class="bi bi-<?= $book ? 'pencil' : 'plus-circle' ?> me-2"></i>
                <?= $book ? 'Izmeni knjigu' : 'Dodaj novu knjigu' ?>
            </h1>

            <div class="card card-no-hover">
                <div class="card-body p-4">
                    <form method="POST" action="<?= APP_URL ?>/librarian/books/<?= $book ? 'edit' : 'add' ?>"
                        id="bookForm" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <?php if ($book): ?>
                            <input type="hidden" name="id" value="<?= $book->id ?>">
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Naslov *</label>
                                <input type="text" class="form-control" name="title" required
                                    value="<?= htmlspecialchars($book->title ?? $old['title'] ?? '') ?>">
                                <div class="invalid-feedback">Naslov je obavezan.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">ISBN</label>
                                <input type="text" class="form-control" name="isbn"
                                    value="<?= htmlspecialchars($book->isbn ?? $old['isbn'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Autor *</label>
                                <input type="text" class="form-control" name="author" required
                                    value="<?= htmlspecialchars($book->author ?? $old['author'] ?? '') ?>">
                                <div class="invalid-feedback">Autor je obavezan.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategorija</label>
                                <select class="form-select" name="category_id">
                                    <option value="">Izaberite kategoriju</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat->id ?>" <?= ($book->category_id ?? $old['category_id'] ?? 0) == $cat->id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lokacija na mapi</label>
                                <select class="form-select" name="location_id">
                                    <option value="">Izaberite lokaciju (opciono)</option>
                                    <?php foreach ($locations as $loc): ?>
                                        <option value="<?= $loc->id ?>" <?= ($book->location_id ?? $old['location_id'] ?? 0) == $loc->id ? 'selected' : '' ?>>
                                            Sprat: <?= $loc->floor ?>, Sektor: <?= htmlspecialchars($loc->sector) ?>,
                                            Polica: <?= htmlspecialchars($loc->shelf) ?>
                                            (<?= htmlspecialchars($loc->name) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Izdavač</label>
                                <input type="text" class="form-control" name="publisher"
                                    value="<?= htmlspecialchars($book->publisher ?? $old['publisher'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Godina izdanja</label>
                                <input type="number" class="form-control" name="publish_year" min="1000"
                                    max="<?= date('Y') ?>"
                                    value="<?= $book->publish_year ?? $old['publish_year'] ?? '' ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Broj strana</label>
                                <input type="number" class="form-control" name="page_count" min="1"
                                    value="<?= $book->page_count ?? $old['page_count'] ?? '' ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jezik</label>
                                <input type="text" class="form-control" name="language"
                                    value="<?= htmlspecialchars($book->language ?? $old['language'] ?? 'Srpski') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ukupno primeraka *</label>
                                <input type="number" class="form-control" name="total_copies" min="1" required
                                    value="<?= $book->total_copies ?? $old['total_copies'] ?? 1 ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Dostupno primeraka</label>
                                <input type="number" class="form-control" name="available_copies" min="0"
                                    value="<?= $book->available_copies ?? $old['available_copies'] ?? 1 ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">URL slike korice</label>
                                <input type="url" class="form-control" name="cover_image"
                                    value="<?= htmlspecialchars($book->cover_image ?? $old['cover_image'] ?? '') ?>"
                                    placeholder="https://...">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Opis</label>
                                <textarea class="form-control" name="description"
                                    rows="4"><?= htmlspecialchars($book->description ?? $old['description'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i><?= $book ? 'Sačuvaj izmene' : 'Dodaj knjigu' ?>
                            </button>
                            <a href="<?= APP_URL ?>/librarian/books" class="btn btn-outline-secondary">Otkaži</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('bookForm').addEventListener('submit', function (e) {
        let valid = true;
        this.querySelectorAll('[required]').forEach(field => {
            field.classList.remove('is-invalid');
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                valid = false;
            }
        });
        if (!valid) e.preventDefault();
    });
</script>
<div class="card book-card">
    <a href="<?= APP_URL ?>/books/show?id=<?= $book->id ?>">
        <?php if ($book->cover_image): ?>
            <img src="<?= htmlspecialchars($book->cover_image) ?>" class="card-img-top book-cover" alt="<?= htmlspecialchars($book->title) ?>">
        <?php else: ?>
            <div class="book-cover-placeholder">
                <i class="bi bi-book"></i>
            </div>
        <?php endif; ?>
    </a>
    <div class="card-body d-flex flex-column">
        <h6 class="card-title">
            <a href="<?= APP_URL ?>/books/show?id=<?= $book->id ?>" class="text-dark text-decoration-none">
                <?= htmlspecialchars($book->title) ?>
            </a>
        </h6>
        <p class="card-text small mb-1"><i class="bi bi-person me-1"></i><?= htmlspecialchars($book->author) ?></p>
        <?php if (isset($book->category_name) && $book->category_name): ?>
            <p class="card-text small mb-2"><i class="bi bi-tag me-1"></i><?= htmlspecialchars($book->category_name) ?></p>
        <?php endif; ?>
        <div class="mt-auto d-flex justify-content-between align-items-center">
            <?php if ($book->available_copies > 0): ?>
                <span class="badge badge-available"><i class="bi bi-check-circle me-1"></i>Dostupno (<?= $book->available_copies ?>)</span>
            <?php else: ?>
                <span class="badge badge-unavailable"><i class="bi bi-x-circle me-1"></i>Nedostupno</span>
            <?php endif; ?>
            <?php
            $rating = \App\Models\Book::getAverageRating($book->id);
            if ($rating > 0):
            ?>
                <span class="stars small">
                    <i class="bi bi-star-fill"></i> <?= $rating ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>

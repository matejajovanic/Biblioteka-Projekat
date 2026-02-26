<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-stars me-2" style="color: var(--accent);"></i><?= htmlspecialchars($pageTitle) ?></h1>
    <div class="row g-4">
        <?php if (empty($books)): ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                <p>Nema novih knjiga u katalogu.</p>
            </div>
        <?php else: ?>
            <?php foreach ($books as $book): ?>
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
                    <?php include VIEWS_PATH . '/partials/book-card.php'; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

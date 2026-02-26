<div class="container my-5">
    <h1 class="mb-2"><i class="bi bi-lightbulb me-2" style="color: var(--accent);"></i>Preporuke za vas</h1>
    <p class="text-muted mb-4">Knjige izabrane na osnovu vaše istorije čitanja (<em>Smart Suggest</em> algoritam)</p>

    <!-- Because You Read -->
    <?php if (!empty($becauseYouRead) && isset($becauseYouRead['book']) && !empty($becauseYouRead['suggestions'])): ?>
        <div class="card card-no-hover mb-4">
            <div class="card-body">
                <h5 class="mb-3">
                    <i class="bi bi-arrow-return-right me-2 text-primary-custom"></i>
                    Zato što ste čitali: <strong>"<?= htmlspecialchars($becauseYouRead['book']->title) ?>"</strong>
                </h5>
                <div class="row g-3">
                    <?php foreach ($becauseYouRead['suggestions'] as $book): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <?php include VIEWS_PATH . '/partials/book-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Recommendations -->
    <h4 class="mb-3"><i class="bi bi-stars me-2"></i>Preporučeno za vas</h4>
    <?php if (empty($recommendations)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-journal-bookmark fs-1 d-block mb-3"></i>
            <h5>Nema dovoljno podataka za preporuke</h5>
            <p>Zadužite nekoliko knjiga da bismo mogli da vam preporučimo naslove.</p>
            <a href="<?= APP_URL ?>/books" class="btn btn-primary">Pogledajte katalog</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($recommendations as $book): ?>
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
                    <?php include VIEWS_PATH . '/partials/book-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
